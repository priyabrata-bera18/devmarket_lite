<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Project;
use App\Models\ProjectDownload;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BuyerDownloadController extends Controller
{
    /**
     * Authorize and serve a purchased project's source ZIP from private local or B2 storage.
     */
    public function download(Request $request, string $orderNumber, Project $project)
    {
        $buyer = Auth::guard('test')->user();

        $order = Order::where('order_number', $orderNumber)->firstOrFail();

        // 1. Verify order ownership
        if ((int) $order->buyer_id !== (int) $buyer->id) {
            abort(403, 'You are not authorized to access this order.');
        }

        // 2. Verify order is paid
        if (!$order->isPaid()) {
            return back()->with('error', 'Source code downloads are only available after payment is verified.');
        }

        // 3. Verify project belongs to this order
        $orderItem = OrderItem::where('order_id', $order->id)
            ->where('project_id', $project->id)
            ->first();

        if (!$orderItem) {
            abort(403, 'This project is not included in the specified order.');
        }

        // 4. Verify source ZIP and disk strictly from Project record
        if (empty($project->source_zip)) {
            return back()->with('error', 'The source code archive is not available for this project.');
        }

        $diskName = $project->source_zip_disk ?: 'local';
        if (!in_array($diskName, ['local', 'b2'], true)) {
            Log::error("Buyer download rejected: Project {$project->id} has unsupported disk.");
            return back()->with('error', 'The project source archive could not be retrieved.');
        }

        $objectPath = $project->source_zip;
        if (str_contains($objectPath, '..') || str_starts_with($objectPath, '/') || str_starts_with($objectPath, '\\')) {
            Log::error("Buyer download security: Invalid archive path on project {$project->id}.");
            return back()->with('error', 'The project source archive could not be retrieved.');
        }

        $cleanTitle = Str::slug($project->title) ?: 'project-' . $project->id;
        $downloadFilename = "{$cleanTitle}_source.zip";

        try {
            $storageDisk = Storage::disk($diskName);

            if (!$storageDisk->exists($objectPath)) {
                Log::warning("Buyer download missing object for project {$project->id} on disk {$diskName}.");
                return back()->with('error', 'The project source code archive was not found on storage.');
            }

            // 5. Log authorized download event
            ProjectDownload::create([
                'order_id' => $order->id,
                'order_item_id' => $orderItem->id,
                'buyer_id' => $buyer->id,
                'project_id' => $project->id,
                'ip_address' => $request->ip(),
                'user_agent' => Str::limit((string) $request->userAgent(), 500),
                'downloaded_at' => now(),
            ]);

            if ($diskName === 'b2') {
                $signedUrl = $storageDisk->temporaryUrl(
                    $objectPath,
                    now()->addMinutes(5),
                    [
                        'ResponseContentDisposition' => 'attachment; filename="' . $downloadFilename . '"',
                        'ResponseContentType' => 'application/zip',
                    ]
                );

                return redirect()->away($signedUrl);
            }

            return $storageDisk->download($objectPath, $downloadFilename, [
                'Content-Type' => 'application/zip',
                'Cache-Control' => 'no-cache, private',
            ]);
        } catch (Exception $e) {
            Log::error("Buyer download exception for order {$order->order_number}, project {$project->id}: " . $e->getMessage());
            return back()->with('error', 'Unable to prepare your download right now. Please try again.');
        }
    }
}
