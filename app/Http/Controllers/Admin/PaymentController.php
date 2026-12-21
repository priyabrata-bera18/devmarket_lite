<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Payment::with(['order.buyer:id,name,email'])->latest();

        if ($search = trim((string) $request->query('search', ''))) {
            $like = '%' . str_replace(['%', '_'], ['\\%', '\\_'], $search) . '%';
            $query->where(function ($q) use ($like) {
                $q->where('provider_payment_id', 'like', $like)
                    ->orWhere('provider_order_id', 'like', $like)
                    ->orWhereHas('order', fn ($oq) => $oq->where('order_number', 'like', $like));
            });
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($currency = $request->query('currency')) {
            $query->where('currency', strtoupper($currency));
        }

        if ($from = $request->query('from')) {
            $query->whereDate('created_at', '>=', $from);
        }

        if ($to = $request->query('to')) {
            $query->whereDate('created_at', '<=', $to);
        }

        $totalCount = Payment::count();
        $verifiedCount = Payment::where('status', Payment::STATUS_VERIFIED)->count();
        $failedCount = Payment::where('status', Payment::STATUS_FAILED)->count();
        $pendingCount = Payment::whereNotIn('status', [Payment::STATUS_VERIFIED, Payment::STATUS_FAILED])->count();
        $successRate = $totalCount > 0 ? round(($verifiedCount / $totalCount) * 100, 1) : 0.0;

        $volumeByCurrency = Payment::where('status', Payment::STATUS_VERIFIED)
            ->selectRaw('UPPER(currency) as curr, SUM(amount) as total')
            ->groupBy('curr')
            ->pluck('total', 'curr');

        $payments = $query->paginate(20)->withQueryString();

        return view('admin.payments.index', compact(
            'payments',
            'totalCount',
            'verifiedCount',
            'failedCount',
            'pendingCount',
            'successRate',
            'volumeByCurrency'
        ));
    }

    public function show(Payment $payment): View
    {
        $payment->load(['order.buyer:id,name,email', 'order.items']);

        return view('admin.payments.show', compact('payment'));
    }
}
