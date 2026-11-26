<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Project;
use App\Models\ProjectReview;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProjectReviewController extends Controller
{
    /**
     * Store a verified-purchase review for an approved project.
     */
    public function store(Request $request, Project $project)
    {
        if ($project->status !== 'approved') {
            abort(404);
        }

        $buyer = Auth::guard('test')->user();

        if ((int) $project->developer_id === (int) $buyer->id) {
            abort(403, 'Developers cannot review their own projects.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1500',
        ]);

        if (ProjectReview::where('project_id', $project->id)->where('buyer_id', $buyer->id)->exists()) {
            return back()->with('error', 'You have already reviewed this project.');
        }

        $paidOrder = Order::where('buyer_id', $buyer->id)
            ->where('status', Order::STATUS_PAID)
            ->whereHas('items', fn ($q) => $q->where('project_id', $project->id))
            ->latest('paid_at')
            ->first();

        if (!$paidOrder) {
            abort(403, 'Only buyers with a verified paid order can review this project.');
        }

        ProjectReview::create([
            'project_id' => $project->id,
            'buyer_id' => $buyer->id,
            'order_id' => $paidOrder->id,
            'rating' => (int) $validated['rating'],
            'comment' => $validated['comment'] ?? null,
            'is_hidden' => false,
        ]);

        return back()->with('success', 'Thank you! Your verified review has been published.');
    }

    /**
     * Update the authenticated buyer's own review.
     */
    public function update(Request $request, ProjectReview $review)
    {
        if ((int) $review->buyer_id !== (int) Auth::guard('test')->id()) {
            abort(403, 'You can only edit your own review.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:1500',
        ]);

        $review->update([
            'rating' => (int) $validated['rating'],
            'comment' => $validated['comment'] ?? null,
        ]);

        return back()->with('success', 'Your review has been updated.');
    }

    /**
     * Delete the authenticated buyer's own review.
     */
    public function destroy(ProjectReview $review)
    {
        if ((int) $review->buyer_id !== (int) Auth::guard('test')->id()) {
            abort(403, 'You can only delete your own review.');
        }

        $review->delete();

        return back()->with('success', 'Your review has been removed.');
    }
}
