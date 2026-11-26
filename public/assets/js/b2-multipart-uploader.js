/**
 * DevMarket Lite - Backblaze B2 Direct Multipart ZIP Uploader
 * 
 * Handles direct browser-to-Backblaze-B2 multipart uploads without routing
 * large file bodies through PHP/Laravel.
 * 
 * Flow:
 * 1. POST /developer/projects/zip-upload/initiate (filename, file_size) -> returns upload_session_id, part_size, total_parts
 * 2. Slices file locally using File.slice()
 * 3. Concurrent worker pool requests presigned part URLs and PUTs slices directly to B2
 * 4. Extracts ETags returned by B2 (via CORS ExposeHeaders)
 * 5. POST /developer/projects/zip-upload/complete (session_id, parts: [{PartNumber, ETag}]) -> verifies & completes
 * 6. Sets hidden inputs in the project form (b2_upload_session_id, source_zip_key)
 */

class B2MultipartUploader {
    /**
     * @param {Object} options
     * @param {string} options.initiateUrl
     * @param {string} options.presignUrl
     * @param {string} options.completeUrl
     * @param {string} options.abortUrl
     * @param {string} options.csrfToken
     * @param {number} [options.concurrency=2]
     * @param {number} [options.maxRetries=3]
     * @param {Function} [options.onProgress] - (percent, bytesUploaded, totalBytes, speedBytesSec) => {}
     * @param {Function} [options.onStateChange] - (state, message) => {}
     * @param {Function} [options.onComplete] - (result) => {}
     * @param {Function} [options.onError] - (error) => {}
     * @param {Function} [options.onAbort] - () => {}
     */
    constructor(options) {
        this.options = Object.assign({
            concurrency: 2,
            maxRetries: 3,
            onProgress: () => {},
            onStateChange: () => {},
            onComplete: () => {},
            onError: () => {},
            onAbort: () => {}
        }, options);

        this.file = null;
        this.projectId = null;
        this.sessionId = null;
        this.objectKey = null;
        this.partSize = null;
        this.totalParts = 0;
        this.completedParts = []; // [{ PartNumber, ETag }]
        this.partProgress = {};   // { partNumber: loadedBytes }

        this.aborted = false;
        this.activeXhrs = new Set();
        this.startTime = 0;
        this.lastProgressTime = 0;
        this.lastLoadedBytes = 0;
        this.currentSpeed = 0; // bytes/sec
    }

    /**
     * Start the upload for a given File object.
     * @param {File} file
     * @param {number|null} [projectId=null]
     */
    async start(file, projectId = null) {
        if (!file) {
            throw new Error('No file provided for upload.');
        }

        if (!file.name.toLowerCase().endsWith('.zip')) {
            throw new Error('Only ZIP archives are supported.');
        }

        this.file = file;
        this.projectId = projectId;
        this.aborted = false;
        this.completedParts = [];
        this.partProgress = {};
        this.activeXhrs.clear();
        this.startTime = Date.now();
        this.lastProgressTime = Date.now();
        this.lastLoadedBytes = 0;

        try {
            this.setState('initiating', 'Initiating secure cloud upload session...');

            // Step 1: Initiate multipart session on backend
            const initResponse = await this._postJson(this.options.initiateUrl, {
                filename: file.name,
                file_size: file.size,
                project_id: this.projectId || undefined
            });

            if (!initResponse.success || !initResponse.upload_session_id) {
                throw new Error(initResponse.message || 'Failed to initialize multipart upload session.');
            }

            this.sessionId = initResponse.upload_session_id;
            this.objectKey = initResponse.object_key;
            this.partSize = initResponse.part_size;
            this.totalParts = initResponse.total_parts;

            // Step 2: Upload parts with bounded concurrency
            this.setState('uploading', `Uploading part 1 of ${this.totalParts}...`);
            await this._uploadAllParts();

            if (this.aborted) {
                return;
            }

            // Step 3: Complete upload session on backend
            this.setState('completing', 'Finalizing and verifying with cloud storage...');
            const completeResponse = await this._postJson(this.options.completeUrl, {
                upload_session_id: this.sessionId,
                parts: this.completedParts
            });

            if (!completeResponse.success) {
                throw new Error(completeResponse.message || 'Failed to complete multipart upload.');
            }

            this.setState('completed', 'Upload and cloud verification complete.');
            this.options.onComplete({
                uploadSessionId: this.sessionId,
                objectKey: this.objectKey,
                fileSize: file.size,
                filename: file.name
            });
        } catch (error) {
            if (this.aborted) {
                return;
            }
            this.setState('error', error.message || 'An error occurred during upload.');
            this.options.onError(error);
        }
    }

    /**
     * Abort the active upload session.
     */
    async abort() {
        if (this.aborted) return;
        this.aborted = true;

        // Cancel all active in-flight XHR PUT requests immediately
        this.activeXhrs.forEach(xhr => {
            try {
                xhr.abort();
            } catch (e) {}
        });
        this.activeXhrs.clear();

        this.setState('aborting', 'Cancelling upload session...');

        if (this.sessionId && this.options.abortUrl) {
            try {
                await this._postJson(this.options.abortUrl, {
                    upload_session_id: this.sessionId
                });
            } catch (e) {
                console.warn('B2MultipartUploader: abort endpoint notification failed:', e);
            }
        }

        this.setState('aborted', 'Upload cancelled.');
        this.options.onAbort();
    }

    /**
     * Upload all sliced chunks using a queue with bounded concurrency.
     */
    async _uploadAllParts() {
        // Queue of part numbers: 1 .. totalParts
        const queue = [];
        for (let i = 1; i <= this.totalParts; i++) {
            queue.push(i);
        }

        const workers = [];
        const concurrency = Math.min(this.options.concurrency, this.totalParts);

        for (let w = 0; w < concurrency; w++) {
            workers.push(this._runWorker(queue));
        }

        await Promise.all(workers);

        // Sort completed parts ascending by PartNumber (B2 S3 CompleteMultipartUpload requirement)
        this.completedParts.sort((a, b) => a.PartNumber - b.PartNumber);
    }

    /**
     * Worker loop consuming part numbers from the queue.
     */
    async _runWorker(queue) {
        while (queue.length > 0 && !this.aborted) {
            const partNumber = queue.shift();
            if (!partNumber) break;

            await this._uploadSinglePartWithRetry(partNumber);
        }
    }

    /**
     * Upload a single part with exponential backoff retries.
     */
    async _uploadSinglePartWithRetry(partNumber) {
        let attempt = 0;
        let lastError = null;

        while (attempt < this.options.maxRetries && !this.aborted) {
            attempt++;
            try {
                // 1. Get presigned URL for this part from backend
                const presignRes = await this._postJson(this.options.presignUrl, {
                    upload_session_id: this.sessionId,
                    part_number: partNumber
                });

                if (!presignRes.success || !presignRes.upload_url) {
                    throw new Error(presignRes.message || `Failed to presign Part ${partNumber}`);
                }

                if (this.aborted) return;

                // 2. Slice file for this part
                const startByte = (partNumber - 1) * this.partSize;
                const endByte = Math.min(startByte + this.partSize, this.file.size);
                const chunk = this.file.slice(startByte, endByte);

                // 3. PUT directly to Backblaze B2 S3 endpoint
                const etag = await this._putChunkToB2(presignRes.upload_url, chunk, partNumber);

                if (this.aborted) return;

                // Clean up outer quotes on ETag if present: '"abcd"' -> 'abcd'
                const cleanEtag = etag ? etag.replace(/^"|"$/g, '') : '';
                this.completedParts.push({
                    PartNumber: partNumber,
                    ETag: cleanEtag
                });

                return; // Part uploaded successfully
            } catch (err) {
                if (this.aborted) return;
                lastError = err;
                console.warn(`B2MultipartUploader: Part ${partNumber} attempt ${attempt} failed:`, err);

                if (attempt < this.options.maxRetries) {
                    // Exponential backoff delay: 1s, 2s, 4s...
                    const delayMs = Math.pow(2, attempt - 1) * 1000;
                    this.setState('retrying', `Retrying part ${partNumber} (attempt ${attempt + 1}/${this.options.maxRetries})...`);
                    await new Promise(r => setTimeout(r, delayMs));
                }
            }
        }

        if (!this.aborted) {
            throw new Error(`Failed to upload part ${partNumber} after ${this.options.maxRetries} attempts: ${lastError ? lastError.message : 'Unknown error'}`);
        }
    }

    /**
     * Perform HTTP PUT of chunk directly to B2 via XMLHttpRequest for accurate upload progress.
     */
    _putChunkToB2(uploadUrl, chunk, partNumber) {
        return new Promise((resolve, reject) => {
            const xhr = new XMLHttpRequest();
            this.activeXhrs.add(xhr);

            xhr.open('PUT', uploadUrl, true);
            xhr.setRequestHeader('Content-Type', 'application/octet-stream');

            xhr.upload.onprogress = (e) => {
                if (this.aborted) return;
                if (e.lengthComputable) {
                    this.partProgress[partNumber] = e.loaded;
                    this._emitOverallProgress();
                }
            };

            xhr.onload = () => {
                this.activeXhrs.delete(xhr);
                if (this.aborted) return;

                if (xhr.status >= 200 && xhr.status < 300) {
                    // In Backblaze B2 / S3, ETag is returned in headers
                    const etag = xhr.getResponseHeader('ETag') || xhr.getResponseHeader('etag');
                    this.partProgress[partNumber] = chunk.size;
                    this._emitOverallProgress();
                    resolve(etag || '');
                } else {
                    reject(new Error(`Backblaze storage returned HTTP ${xhr.status}: ${xhr.statusText || 'Upload failed'}`));
                }
            };

            xhr.onerror = () => {
                this.activeXhrs.delete(xhr);
                reject(new Error(`Network error communicating directly with cloud storage for part ${partNumber}. Check CORS/Connectivity.`));
            };

            xhr.onabort = () => {
                this.activeXhrs.delete(xhr);
                reject(new Error(`Part ${partNumber} upload aborted.`));
            };

            xhr.ontimeout = () => {
                this.activeXhrs.delete(xhr);
                reject(new Error(`Part ${partNumber} direct cloud upload timed out.`));
            };

            xhr.timeout = 180000; // 3 minute timeout per chunk
            xhr.send(chunk);
        });
    }

    /**
     * Calculate and emit aggregated overall upload progress.
     */
    _emitOverallProgress() {
        let totalUploadedBytes = 0;
        for (const p in this.partProgress) {
            totalUploadedBytes += this.partProgress[p];
        }

        // Clamp between 0 and file.size
        totalUploadedBytes = Math.min(totalUploadedBytes, this.file.size);

        const now = Date.now();
        const timeDiffSec = (now - this.lastProgressTime) / 1000;

        if (timeDiffSec >= 0.5) {
            const bytesSince = totalUploadedBytes - this.lastLoadedBytes;
            this.currentSpeed = timeDiffSec > 0 ? (bytesSince / timeDiffSec) : 0;
            this.lastLoadedBytes = totalUploadedBytes;
            this.lastProgressTime = now;
        }

        const percent = this.file.size > 0 ? Math.round((totalUploadedBytes / this.file.size) * 100) : 0;

        // If completed parts count is known, reflect in state
        const partsDone = this.completedParts.length;
        if (partsDone < this.totalParts) {
            this.setState('uploading', `Uploading part ${Math.min(partsDone + 1, this.totalParts)} of ${this.totalParts} (${percent}%)...`);
        }

        this.options.onProgress(percent, totalUploadedBytes, this.file.size, this.currentSpeed);
    }

    /**
     * Helper to perform POST JSON request to Laravel backend.
     */
    async _postJson(url, data) {
        const response = await fetch(url, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': this.options.csrfToken,
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify(data)
        });

        let json = null;
        try {
            json = await response.json();
        } catch (e) {
            throw new Error(`Server returned non-JSON response (${response.status} ${response.statusText}).`);
        }

        if (!response.ok) {
            const errText = (json && (json.message || (json.errors ? Object.values(json.errors).flat().join(', ') : ''))) || `HTTP ${response.status}`;
            throw new Error(errText);
        }

        return json;
    }

    setState(state, message) {
        this.options.onStateChange(state, message);
    }

    /**
     * Format byte sizes into readable string: 10.5 MB, etc.
     */
    static formatBytes(bytes, decimals = 2) {
        if (!+bytes) return '0 B';
        const k = 1024;
        const dm = decimals < 0 ? 0 : decimals;
        const sizes = ['B', 'KB', 'MB', 'GB', 'TB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return `${parseFloat((bytes / Math.pow(k, i)).toFixed(dm))} ${sizes[i]}`;
    }
}

window.B2MultipartUploader = B2MultipartUploader;
