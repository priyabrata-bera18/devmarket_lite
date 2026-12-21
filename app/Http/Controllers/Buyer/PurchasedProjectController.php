<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Project;
use App\Models\ProjectDocumentationFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PurchasedProjectController extends Controller
{
    /**
     * Centralized purchase ownership authorization for the authenticated buyer.
     */
    protected function authorizePurchasedProject(Project $project): OrderItem
    {
        $buyer = Auth::guard('test')->user();
        if (!$buyer || $buyer->role !== 'buyer') {
            abort(403, 'Buyer authorization required.');
        }

        $orderItem = OrderItem::where('project_id', $project->id)
            ->whereHas('order', function ($q) use ($buyer) {
                $q->where('buyer_id', $buyer->id)
                    ->where('status', Order::STATUS_PAID);
            })
            ->with('order')
            ->latest()
            ->first();

        if (!$orderItem) {
            abort(403, 'You do not have a verified purchase for this project.');
        }

        return $orderItem;
    }

    /**
     * Display the Buyer Purchased Project Details & Documentation Center.
     */
    public function show(Project $project)
    {
        $orderItem = $this->authorizePurchasedProject($project);

        $project->load([
            'category.parent',
            'technologies',
            'developer',
            'images',
            'documentation',
            'documentationFiles',
        ]);

        return view('buyer.purchased-projects.show', compact('project', 'orderItem'));
    }

    /**
     * Securely stream or download a private documentation file for an authorized buyer.
     */
    public function downloadDocumentationFile(Project $project, ProjectDocumentationFile $file)
    {
        $this->authorizePurchasedProject($project);

        if ((int) $file->project_id !== (int) $project->id) {
            abort(404);
        }

        $objectPath = $file->file_path;
        if (str_contains($objectPath, '..') || str_starts_with($objectPath, '/') || str_starts_with($objectPath, '\\')) {
            abort(403, 'Invalid documentation file path.');
        }

        if (!Storage::disk('local')->exists($objectPath)) {
            return back()->with('error', 'Documentation file was not found on storage.');
        }

        if ($file->file_type === ProjectDocumentationFile::TYPE_SCREENSHOT) {
            return Storage::disk('local')->response($objectPath, $file->original_name, [
                'Cache-Control' => 'no-cache, private',
            ]);
        }

        return Storage::disk('local')->download($objectPath, $file->original_name, [
            'Cache-Control' => 'no-cache, private',
        ]);
    }
}
