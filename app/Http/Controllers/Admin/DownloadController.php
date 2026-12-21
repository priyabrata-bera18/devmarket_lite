<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProjectDownload;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DownloadController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'buyer'        => ['nullable', 'string', 'max:120'],
            'project'      => ['nullable', 'string', 'max:120'],
            'developer'    => ['nullable', 'string', 'max:120'],
            'order_number' => ['nullable', 'string', 'max:80'],
            'disk'         => ['nullable', 'in:local,b2'],
            'date_from'    => ['nullable', 'date'],
            'date_to'      => ['nullable', 'date'],
        ]);

        // Part A — Summary Statistics from real database records
        $totalDownloads = ProjectDownload::count();
        $todayDownloads = ProjectDownload::whereDate('downloaded_at', Carbon::today())->count();
        $monthDownloads = ProjectDownload::whereYear('downloaded_at', Carbon::now()->year)
            ->whereMonth('downloaded_at', Carbon::now()->month)
            ->count();
        $uniqueBuyers = ProjectDownload::distinct('buyer_id')->count('buyer_id');

        $mostDownloadedProjects = ProjectDownload::query()
            ->select('project_id', DB::raw('COUNT(*) as downloads_count'))
            ->with('project:id,title')
            ->groupBy('project_id')
            ->orderByDesc('downloads_count')
            ->limit(5)
            ->get();

        // Part B & C — Filtered & Paginated Downloads
        $query = ProjectDownload::query()
            ->with([
                'buyer:id,name,email',
                'project:id,title,developer_id,source_zip_disk',
                'project.developer:id,name,email',
                'order:id,order_number,status,subtotal_amount',
            ])
            ->latest('downloaded_at')
            ->latest('id');

        if (!empty($validated['buyer'])) {
            $buyerTerm = trim($validated['buyer']);
            $query->whereHas('buyer', function ($q) use ($buyerTerm) {
                $q->where('name', 'like', "%{$buyerTerm}%")
                  ->orWhere('email', 'like', "%{$buyerTerm}%");
            });
        }

        if (!empty($validated['project'])) {
            $projectTerm = trim($validated['project']);
            $query->whereHas('project', function ($q) use ($projectTerm) {
                $q->where('title', 'like', "%{$projectTerm}%");
            });
        }

        if (!empty($validated['developer'])) {
            $devTerm = trim($validated['developer']);
            $query->whereHas('project.developer', function ($q) use ($devTerm) {
                $q->where('name', 'like', "%{$devTerm}%")
                  ->orWhere('email', 'like', "%{$devTerm}%");
            });
        }

        if (!empty($validated['order_number'])) {
            $orderTerm = trim($validated['order_number']);
            $query->whereHas('order', function ($q) use ($orderTerm) {
                $q->where('order_number', 'like', "%{$orderTerm}%");
            });
        }

        if (!empty($validated['disk'])) {
            $disk = $validated['disk'];
            $query->whereHas('project', function ($q) use ($disk) {
                $q->where('source_zip_disk', $disk);
            });
        }

        if (!empty($validated['date_from'])) {
            $query->whereDate('downloaded_at', '>=', $validated['date_from']);
        }

        if (!empty($validated['date_to'])) {
            $query->whereDate('downloaded_at', '<=', $validated['date_to']);
        }

        $downloads = $query->paginate(20)->withQueryString();

        return view('admin.downloads.index', [
            'downloads'              => $downloads,
            'totalDownloads'         => $totalDownloads,
            'todayDownloads'         => $todayDownloads,
            'monthDownloads'         => $monthDownloads,
            'uniqueBuyers'           => $uniqueBuyers,
            'mostDownloadedProjects' => $mostDownloadedProjects,
            'filters'                => $validated,
        ]);
    }

    public function show(ProjectDownload $download)
    {
        $download->load([
            'buyer:id,name,email,role',
            'project:id,title,slug,developer_id,source_zip_disk,price',
            'project.developer:id,name,email',
            'order:id,order_number,status,subtotal_amount,currency,paid_at,created_at',
            'order.payments:id,order_id,status,amount,currency,provider,provider_order_id,provider_payment_id',
            'orderItem',
        ]);

        return view('admin.downloads.show', [
            'download' => $download,
        ]);
    }
}
