<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProjectReview;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('search', ''));
        $visibility = $request->query('visibility', 'all');

        $query = ProjectReview::with(['project', 'buyer', 'order'])->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('comment', 'like', "%{$search}%")
                    ->orWhereHas('project', fn ($pq) => $pq->where('title', 'like', "%{$search}%"))
                    ->orWhereHas('buyer', fn ($bq) => $bq->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            });
        }

        if ($visibility === 'hidden') {
            $query->where('is_hidden', true);
        } elseif ($visibility === 'visible') {
            $query->where('is_hidden', false);
        }

        $reviews = $query->paginate(15)->withQueryString();

        return view('admin.reviews.index', compact('reviews', 'search', 'visibility'));
    }

    public function toggleVisibility(ProjectReview $review)
    {
        $review->update(['is_hidden' => !$review->is_hidden]);

        return back()->with('success', $review->is_hidden ? 'Review hidden from public view.' : 'Review restored to public view.');
    }

    public function destroy(ProjectReview $review)
    {
        $review->delete();

        return back()->with('success', 'Review deleted permanently.');
    }
}
