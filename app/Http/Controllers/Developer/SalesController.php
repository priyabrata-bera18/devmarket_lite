<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SalesController extends Controller
{
    /**
     * Display the authenticated developer's sales history and gross revenue overview.
     */
    public function index(Request $request)
    {
        $developer = Auth::guard('test')->user();

        $validated = $request->validate([
            'search' => 'nullable|string|max:120',
            'project_id' => 'nullable|integer',
            'date_from' => 'nullable|date',
            'date_to' => 'nullable|date',
        ]);

        $search = trim((string) ($validated['search'] ?? ''));
        $projectId = $validated['project_id'] ?? null;
        $dateFrom = $validated['date_from'] ?? null;
        $dateTo = $validated['date_to'] ?? null;

        $paidBase = OrderItem::where('developer_id', $developer->id)
            ->whereHas('order', fn ($q) => $q->where('status', Order::STATUS_PAID));

        $totalSalesCount = (clone $paidBase)->count();
        $distinctProjectsSoldCount = (clone $paidBase)->distinct('project_id')->count('project_id');
        $revenueByCurrency = (clone $paidBase)
            ->selectRaw('currency, SUM(unit_price) as total')
            ->groupBy('currency')
            ->orderBy('currency')
            ->get();

        $query = (clone $paidBase)
            ->with(['order', 'project'])
            ->latest();

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('project_title_snapshot', 'like', "%{$search}%")
                    ->orWhereHas('order', fn ($oq) => $oq->where('order_number', 'like', "%{$search}%"));
            });
        }

        if (!empty($projectId)) {
            $query->where('project_id', (int) $projectId);
        }

        if (!empty($dateFrom)) {
            $query->whereHas('order', fn ($oq) => $oq->whereDate('paid_at', '>=', $dateFrom));
        }

        if (!empty($dateTo)) {
            $query->whereHas('order', fn ($oq) => $oq->whereDate('paid_at', '<=', $dateTo));
        }

        $sales = $query->paginate(15)->withQueryString();

        $developerProjects = Project::where('developer_id', $developer->id)
            ->orderBy('title')
            ->get(['id', 'title']);

        return view('developer.sales.index', compact(
            'sales',
            'totalSalesCount',
            'distinctProjectsSoldCount',
            'revenueByCurrency',
            'developerProjects',
            'search',
            'projectId',
            'dateFrom',
            'dateTo'
        ));
    }
}
