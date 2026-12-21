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
        $visibility = (string) $request->query('visibility', 'all');
        $rating = (string) $request->query('rating', 'all');
        $sort = (string) $request->query('sort', 'newest');

        $query = ProjectReview::with(['project:id,title,slug,thumbnail', 'buyer:id,name,email', 'order:id,order_number']);

        if ($search !== '') {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $search) . '%';
            $query->where(function ($q) use ($like) {
                $q->where('comment', 'like', $like)
                    ->orWhereHas('project', fn ($pq) => $pq->where('title', 'like', $like))
                    ->orWhereHas('buyer', fn ($bq) => $bq->where('name', 'like', $like)->orWhere('email', 'like', $like));
            });
        }

        if ($visibility === 'hidden') {
            $query->where('is_hidden', true);
        } elseif ($visibility === 'visible') {
            $query->where('is_hidden', false);
        }

        if (in_array($rating, ['1', '2', '3', '4', '5'], true)) {
            $query->where('rating', (int) $rating);
        }

        match ($sort) {
            'oldest' => $query->oldest(),
            'highest' => $query->orderByDesc('rating')->latest(),
            'lowest' => $query->orderBy('rating')->latest(),
            default => $query->latest(),
        };

        $totalReviews = ProjectReview::count();
        $visibleReviews = ProjectReview::where('is_hidden', false)->count();
        $hiddenReviews = ProjectReview::where('is_hidden', true)->count();
        $avgRating = round((float) (ProjectReview::avg('rating') ?? 0), 2);

        $reviews = $query->paginate(15)->withQueryString();

        return view('admin.reviews.index', compact(
            'reviews',
            'search',
            'visibility',
            'rating',
            'sort',
            'totalReviews',
            'visibleReviews',
            'hiddenReviews',
            'avgRating'
        ));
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
