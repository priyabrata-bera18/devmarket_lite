<?php

namespace App\Services;

use App\Models\B2MultipartUpload;
use App\Models\Project;
use App\Models\Registration;
use Aws\S3\S3Client;
use Exception;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class B2MultipartUploadService
{
    protected ?S3Client $s3Client = null;
    protected string $bucket;
    protected string $diskName;
    protected int $chunkSizeBytes;
    protected int $maxSizeBytes;
    protected int $presignedTtlMinutes;
    protected int $sessionTtlHours;

    public function __construct(?S3Client $s3Client = null)
    {
        $this->diskName = config('devmarket.zip_upload.disk', 'b2');
        $this->bucket = (string) config("filesystems.disks.{$this->diskName}.bucket");
        $this->chunkSizeBytes = (int) config('devmarket.zip_upload.chunk_size_bytes', 10 * 1024 * 1024);
        $this->maxSizeBytes = (int) config('devmarket.zip_upload.max_size_bytes', 1024 * 1024 * 1024);
        $this->presignedTtlMinutes = (int) config('devmarket.zip_upload.presigned_url_ttl_minutes', 20);
        $this->sessionTtlHours = (int) config('devmarket.zip_upload.session_ttl_hours', 2);

        $this->s3Client = $s3Client;
    }

    /**
     * Get or instantiate the underlying AWS S3 Client.
     */
    public function getS3Client(): S3Client
    {
        if ($this->s3Client !== null) {
            return $this->s3Client;
        }

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk($this->diskName);
        return $disk->getClient();
    }

    /**
     * Initiate a secure multipart upload session on B2.
     *
     * @throws Exception
     */
    public function initiate(Registration $developer, string $clientFilename, int $fileSize, ?int $projectId = null): B2MultipartUpload
    {
        // 1. Validate file extension
        $extension = strtolower(pathinfo($clientFilename, PATHINFO_EXTENSION));
        if ($extension !== 'zip') {
            throw new Exception("Only ZIP archives (.zip) are permitted for project source code archives.");
        }

        // 2. Validate file size boundary (configurable, default 1 GiB)
        if ($fileSize <= 0) {
            throw new Exception("File size must be greater than zero bytes.");
        }
        if ($fileSize > $this->maxSizeBytes) {
            $maxMb = round($this->maxSizeBytes / (1024 * 1024));
            throw new Exception("Source code archive exceeds the maximum allowed size of {$maxMb} MB.");
        }

        // 3. If projectId provided, enforce project ownership
        if ($projectId) {
            $project = Project::find($projectId);
            if (!$project || (int) $project->developer_id !== (int) $developer->id) {
                throw new Exception("Unauthorized: You do not own the project associated with this upload.", 403);
            }
        }

        // 4. Calculate total parts
        $totalParts = (int) ceil($fileSize / $this->chunkSizeBytes);
        if ($totalParts < 1) {
            $totalParts = 1;
        }
        if ($totalParts > 10000) {
            throw new Exception("Archive requires too many parts ({$totalParts} > 10000). Upload rejected.");
        }

        // 5. Generate random, unguessable object key
        $randomHash = Str::random(24);
        $timestamp = time();
        $safeBasename = Str::slug(pathinfo($clientFilename, PATHINFO_FILENAME));
        if (empty($safeBasename)) {
            $safeBasename = 'archive';
        }
        $objectKey = "projects/source-zips/{$timestamp}_{$randomHash}_{$safeBasename}.zip";

        // 6. Execute createMultipartUpload on Backblaze B2 via S3 SDK
        $s3 = $this->getS3Client();
        $createResult = $s3->createMultipartUpload([
            'Bucket' => $this->bucket,
            'Key' => $objectKey,
            'ContentType' => 'application/zip',
            'Metadata' => [
                'developer_id' => (string) $developer->id,
                'original_filename' => $clientFilename,
            ],
        ]);

        $uploadId = (string) $createResult['UploadId'];

        // 7. Persist upload session record in database
        return B2MultipartUpload::create([
            'developer_id' => $developer->id,
            'project_id' => $projectId,
            'upload_id' => $uploadId,
            'object_key' => $objectKey,
            'client_filename' => $clientFilename,
            'file_size' => $fileSize,
            'part_size' => $this->chunkSizeBytes,
            'total_parts' => $totalParts,
            'status' => 'initiated',
            'expires_at' => now()->addHours($this->sessionTtlHours),
        ]);
    }

    /**
     * Generate a short-lived presigned URL for an individual part.
     *
     * @throws Exception
     */
    public function presignPart(Registration $developer, int $uploadSessionId, int $partNumber): array
    {
        $session = B2MultipartUpload::findOrFail($uploadSessionId);

        // Security check: Developer session ownership
        if ((int) $session->developer_id !== (int) $developer->id) {
            throw new Exception("Access denied: You do not own this upload session.", 403);
        }

        // Security check: State must be initiated or uploading
        if (!in_array($session->status, ['initiated', 'uploading'], true)) {
            throw new Exception("Cannot upload part: Upload session is {$session->status}.");
        }

        // Security check: Expiration
        if ($session->isExpired()) {
            throw new Exception("Upload session has expired. Please initiate a new upload.");
        }

        // Security check: Part number range
        if ($partNumber < 1 || $partNumber > $session->total_parts) {
            throw new Exception("Invalid part number ({$partNumber}). Allowed range: 1 to {$session->total_parts}.");
        }

        $s3 = $this->getS3Client();
        $command = $s3->getCommand('UploadPart', [
            'Bucket' => $this->bucket,
            'Key' => $session->object_key,
            'UploadId' => $session->upload_id,
            'PartNumber' => $partNumber,
        ]);

        $presignedRequest = $s3->createPresignedRequest(
            $command,
            "+{$this->presignedTtlMinutes} minutes"
        );

        // Transition status to 'uploading' if it was initiated
        if ($session->status === 'initiated') {
            $session->update(['status' => 'uploading']);
        }

        return [
            'part_number' => $partNumber,
            'upload_url' => (string) $presignedRequest->getUri(),
            'expires_in_seconds' => $this->presignedTtlMinutes * 60,
        ];
    }

    /**
     * Complete multipart upload with server-side part verification via B2 ListParts.
     *
     * @param Registration $developer
     * @param int $uploadSessionId
     * @param array $clientParts Array of ['PartNumber' => int, 'ETag' => string]
     * @return B2MultipartUpload
     * @throws Exception
     */
    public function complete(Registration $developer, int $uploadSessionId, array $clientParts): B2MultipartUpload
    {
        $session = B2MultipartUpload::findOrFail($uploadSessionId);

        // Security check: Session ownership
        if ((int) $session->developer_id !== (int) $developer->id) {
            throw new Exception("Access denied: You do not own this upload session.", 403);
        }

        // Security check: State
        if ($session->status === 'completed') {
            return $session; // Idempotent return
        }
        if (!in_array($session->status, ['initiated', 'uploading'], true)) {
            throw new Exception("Cannot complete upload: Session is {$session->status}.");
        }

        // Security check: Expiration
        if ($session->isExpired()) {
            throw new Exception("Upload session has expired.");
        }

        $s3 = $this->getS3Client();

        // 1. Query B2 via ListParts to verify parts uploaded to cloud storage
        $listPartsResult = $s3->listParts([
            'Bucket' => $this->bucket,
            'Key' => $session->object_key,
            'UploadId' => $session->upload_id,
        ]);

        $b2Parts = $listPartsResult['Parts'] ?? [];
        $verifiedParts = [];

        // Map B2 parts by PartNumber => ETag
        $b2PartsMap = [];
        foreach ($b2Parts as $p) {
            $pNum = (int) $p['PartNumber'];
            $b2PartsMap[$pNum] = trim($p['ETag'], '"');
        }

        if (count($b2PartsMap) < $session->total_parts) {
            throw new Exception("Incomplete upload: B2 has recorded " . count($b2PartsMap) . " of {$session->total_parts} required parts.");
        }

        // Build verified part list matching B2 actual ETags
        for ($i = 1; $i <= $session->total_parts; $i++) {
            if (!isset($b2PartsMap[$i])) {
                throw new Exception("Missing part #{$i} on cloud storage.");
            }
            $verifiedParts[] = [
                'PartNumber' => $i,
                'ETag' => '"' . $b2PartsMap[$i] . '"',
            ];
        }

        // 2. Complete multipart upload on B2
        $s3->completeMultipartUpload([
            'Bucket' => $this->bucket,
            'Key' => $session->object_key,
            'UploadId' => $session->upload_id,
            'MultipartUpload' => [
                'Parts' => $verifiedParts,
            ],
        ]);

        // 3. Verify final object existence and size on B2
        $headResult = $s3->headObject([
            'Bucket' => $this->bucket,
            'Key' => $session->object_key,
        ]);

        $finalContentLength = (int) ($headResult['ContentLength'] ?? 0);
        if ($finalContentLength <= 0) {
            throw new Exception("Final cloud object verification failed: Content length is zero.");
        }

        // 4. Update session record
        $session->update([
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        return $session;
    }

    /**
     * Abort multipart upload on B2 and mark session aborted (Idempotent).
     *
     * @throws Exception
     */
    public function abort(Registration $developer, int $uploadSessionId): bool
    {
        $session = B2MultipartUpload::findOrFail($uploadSessionId);

        // Security check: Session ownership
        if ((int) $session->developer_id !== (int) $developer->id) {
            throw new Exception("Access denied: You do not own this upload session.", 403);
        }

        // Idempotent: If already aborted, return true
        if ($session->status === 'aborted') {
            return true;
        }

        // Never abort or delete completed objects merely via abort
        if ($session->status === 'completed') {
            throw new Exception("Cannot abort: Upload has already completed.");
        }

        try {
            $s3 = $this->getS3Client();
            $s3->abortMultipartUpload([
                'Bucket' => $this->bucket,
                'Key' => $session->object_key,
                'UploadId' => $session->upload_id,
            ]);
        } catch (\Throwable $e) {
            Log::warning("B2 abortMultipartUpload warning for session {$session->id}: " . $e->getMessage());
        }

        $session->update([
            'status' => 'aborted',
        ]);

        return true;
    }
}
