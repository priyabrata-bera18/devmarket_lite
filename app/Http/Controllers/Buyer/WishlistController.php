<?php

namespace App\Http\Controllers\Buyer;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WishlistController extends Controller
{
    public function index(Request $request)
    {
        $buyer = Auth::guard('test')->user();

        $wishlists = Wishlist::where('buyer_id', $buyer->id)
            ->whereHas('project', fn ($q) => $q->where('status', 'approved'))
            ->with(['project.developer', 'project.category', 'project.technologies', 'project.images'])
            ->latest()
            ->paginate(12);

        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'wishlist_count' => $wishlists->total(),
                'projects' => $wishlists->items(),
            ]);
        }

        return view('buyer.wishlist', compact('buyer', 'wishlists'));
    }

    public function store(Request $request, $projectId): JsonResponse
    {
        $buyer = Auth::guard('test')->user();

        $project = Project::where('id', $projectId)->where('status', 'approved')->first();
        if (!$project) {
            return response()->json([
                'success' => false,
                'message' => 'Project not found or unavailable.',
            ], 404);
        }

        DB::transaction(function () use ($buyer, $project) {
            Wishlist::firstOrCreate([
                'buyer_id' => $buyer->id,
                'project_id' => $project->id,
            ]);
        });

        $count = Wishlist::where('buyer_id', $buyer->id)
            ->whereHas('project', fn ($q) => $q->where('status', 'approved'))
            ->count();

        return response()->json([
            'success' => true,
            'message' => 'Added to your wishlist.',
            'is_wishlisted' => true,
            'wishlist_count' => $count,
        ]);
    }

    public function destroy(Request $request, $projectId): JsonResponse
    {
        $buyer = Auth::guard('test')->user();

        Wishlist::where('buyer_id', $buyer->id)
            ->where('project_id', $projectId)
            ->delete();

        $count = Wishlist::where('buyer_id', $buyer->id)
            ->whereHas('project', fn ($q) => $q->where('status', 'approved'))
            ->count();

        return response()->json([
            'success' => true,
            'message' => 'Removed from your wishlist.',
            'is_wishlisted' => false,
            'wishlist_count' => $count,
        ]);
    }

    public function status($projectId): JsonResponse
    {
        $buyer = Auth::guard('test')->user();

        $isWishlisted = Wishlist::where('buyer_id', $buyer->id)
            ->where('project_id', $projectId)
            ->exists();

        $count = Wishlist::where('buyer_id', $buyer->id)
            ->whereHas('project', fn ($q) => $q->where('status', 'approved'))
            ->count();

        return response()->json([
            'success' => true,
            'is_wishlisted' => $isWishlisted,
            'wishlist_count' => $count,
        ]);
    }

    public function count(): JsonResponse
    {
        $buyer = Auth::guard('test')->user();

        $count = Wishlist::where('buyer_id', $buyer->id)
            ->whereHas('project', fn ($q) => $q->where('status', 'approved'))
            ->count();

        return response()->json([
            'success' => true,
            'wishlist_count' => $count,
        ]);
    }
}
