<?php

namespace App\Http\Controllers;

use App\Models\B2MultipartUpload;
use App\Services\AiTechnologyAnalyzer;
use App\Services\B2MultipartUploadService;
use App\Services\ProjectTechnologyDetector;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class B2MultipartUploadController extends Controller
{
    protected B2MultipartUploadService $uploadService;

    public function __construct(B2MultipartUploadService $uploadService)
    {
        $this->uploadService = $uploadService;
    }

    /**
     * Helper to get authenticated developer from 'test' guard.
     */
    protected function getAuthenticatedDeveloper()
    {
        $developer = Auth::guard('test')->user();

        if (!$developer || $developer->role !== 'developer') {
            abort(403, 'Access denied. Developer account required.');
        }

        return $developer;
    }

    /**
     * 1. Initiate Multipart Upload Session.
     */
    public function initiate(Request $request): JsonResponse
    {
        $developer = $this->getAuthenticatedDeveloper();

        $maxBytes = config('devmarket.zip_upload.max_size_bytes', 1024 * 1024 * 1024);

        $validated = $request->validate([
            'filename' => 'required|string|max:255',
            'file_size' => "required|integer|min:1|max:{$maxBytes}",
            'project_id' => 'nullable|integer|exists:projects,id',
        ], [
            'filename.required' => 'Filename is required.',
            'file_size.required' => 'File size in bytes is required.',
            'file_size.max' => 'File size exceeds maximum allowed upload capacity.',
            'project_id.exists' => 'The associated project does not exist.',
        ]);

        try {
            $session = $this->uploadService->initiate(
                $developer,
                $validated['filename'],
                (int) $validated['file_size'],
                isset($validated['project_id']) ? (int) $validated['project_id'] : null
            );

            return response()->json([
                'success' => true,
                'message' => 'Multipart upload session initiated.',
                'upload_session_id' => $session->id,
                'object_key' => $session->object_key,
                'part_size' => $session->part_size,
                'total_parts' => $session->total_parts,
                'expires_at' => $session->expires_at->toIso8601String(),
            ]);
        } catch (Exception $e) {
            $code = $e->getCode() === 403 ? 403 : 422;
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $code);
        }
    }

    /**
     * 2. Presign Individual Part.
     */
    public function presignPart(Request $request): JsonResponse
    {
        $developer = $this->getAuthenticatedDeveloper();

        $validated = $request->validate([
            'upload_session_id' => 'required|integer|exists:b2_multipart_uploads,id',
            'part_number' => 'required|integer|min:1',
        ]);

        try {
            $result = $this->uploadService->presignPart(
                $developer,
                (int) $validated['upload_session_id'],
                (int) $validated['part_number']
            );

            return response()->json([
                'success' => true,
                'part_number' => $result['part_number'],
                'upload_url' => $result['upload_url'],
                'expires_in_seconds' => $result['expires_in_seconds'],
            ]);
        } catch (Exception $e) {
            $code = $e->getCode() === 403 ? 403 : 422;
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $code);
        }
    }

    /**
     * 3. Complete Multipart Upload.
     */
    public function complete(Request $request): JsonResponse
    {
        $developer = $this->getAuthenticatedDeveloper();

        $validated = $request->validate([
            'upload_session_id' => 'required|integer|exists:b2_multipart_uploads,id',
            'parts' => 'required|array',
            'parts.*.PartNumber' => 'required|integer|min:1',
            'parts.*.ETag' => 'required|string',
        ]);

        try {
            $session = $this->uploadService->complete(
                $developer,
                (int) $validated['upload_session_id'],
                $validated['parts']
            );

            return response()->json([
                'success' => true,
                'message' => 'Multipart upload completed and verified successfully.',
                'upload_session_id' => $session->id,
                'object_key' => $session->object_key,
                'file_size' => $session->file_size,
                'completed_at' => $session->completed_at ? $session->completed_at->toIso8601String() : null,
            ]);
        } catch (Exception $e) {
            $code = $e->getCode() === 403 ? 403 : 422;
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $code);
        }
    }

    /**
     * 4. Abort Multipart Upload.
     */
    public function abort(Request $request): JsonResponse
    {
        $developer = $this->getAuthenticatedDeveloper();

        $validated = $request->validate([
            'upload_session_id' => 'required|integer|exists:b2_multipart_uploads,id',
        ]);

        try {
            $this->uploadService->abort(
                $developer,
                (int) $validated['upload_session_id']
            );

            return response()->json([
                'success' => true,
                'message' => 'Multipart upload session aborted.',
            ]);
        } catch (Exception $e) {
            $code = $e->getCode() === 403 ? 403 : 422;
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], $code);
        }
    }

    /**
     * 5. Analyze Completed B2 ZIP Upload Before Project Submission.
     */
    public function analyze(
        Request $request,
        ProjectTechnologyDetector $detector,
        AiTechnologyAnalyzer $aiAnalyzer
    ): JsonResponse {
        $developer = $this->getAuthenticatedDeveloper();

        $validated = $request->validate([
            'upload_session_id' => 'required|integer|exists:b2_multipart_uploads,id',
        ]);

        $session = B2MultipartUpload::findOrFail((int) $validated['upload_session_id']);

        if ((int) $session->developer_id !== (int) $developer->id) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to this upload session.',
            ], 403);
        }

        if (!$session->isCompleted() || $session->isExpired()) {
            return response()->json([
                'success' => false,
                'message' => 'Upload session must be completed and active before analysis.',
            ], 422);
        }

        $tempZipPath = null;
        try {
            $tempZipPath = tempnam(sys_get_temp_dir(), 'b2_pre_scan_');
            $tempHandle = fopen($tempZipPath, 'wb');
            if (!$tempHandle) {
                throw new Exception('Unable to create temporary file for ZIP analysis.');
            }

            $stream = Storage::disk('b2')->readStream($session->object_key);
            if (!$stream) {
                fclose($tempHandle);
                throw new Exception('Unable to stream uploaded ZIP from Backblaze B2.');
            }

            while (!feof($stream)) {
                $chunk = fread($stream, 1024 * 1024);
                if ($chunk !== false && strlen($chunk) > 0) {
                    fwrite($tempHandle, $chunk);
                }
            }

            fclose($tempHandle);
            if (is_resource($stream)) {
                fclose($stream);
            }

            $rawDetections = $detector->detectFromZip($tempZipPath);
            $analyzed = $aiAnalyzer->analyze($rawDetections);

            $matchedIds = [];
            $unmatched = [];

            foreach ($analyzed['detections'] as $item) {
                if (!empty($item['is_matched']) && !empty($item['is_active']) && !empty($item['technology_id'])) {
                    $matchedIds[] = (int) $item['technology_id'];
                } else {
                    $unmatched[] = $item;
                }
            }

            return response()->json([
                'success' => true,
                'analysis_method' => $analyzed['method'],
                'analysis_provider' => $analyzed['provider'],
                'detected_count' => count($analyzed['detections']),
                'detected_technologies' => $analyzed['detections'],
                'matched_technology_ids' => array_values(array_unique($matchedIds)),
                'unmatched_technologies' => $unmatched,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 422);
        } finally {
            if ($tempZipPath && is_file($tempZipPath)) {
                @unlink($tempZipPath);
            }
        }
    }
}
