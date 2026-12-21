<?php

namespace App\Http\Controllers\Developer;

use App\Http\Controllers\Controller;
use App\Models\DeveloperEarning;
use App\Models\DeveloperPayoutAccount;
use App\Models\WithdrawalRequest;
use App\Services\DeveloperBalanceService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WithdrawalController extends Controller
{
    public function __construct(protected DeveloperBalanceService $balanceService) {}

    public function earnings()
    {
        $developer = Auth::guard('test')->user();
        $summary = $this->balanceService->getBalanceSummary($developer->id, 'INR');

        $earnings = DeveloperEarning::where('developer_id', $developer->id)
            ->with(['order', 'orderItem.project'])
            ->latest()
            ->paginate(15);

        $payoutAccounts = DeveloperPayoutAccount::where('developer_id', $developer->id)->latest()->get();

        return view('developer.withdrawals.earnings', compact('developer', 'summary', 'earnings', 'payoutAccounts'));
    }

    public function index()
    {
        $developer = Auth::guard('test')->user();
        $summary = $this->balanceService->getBalanceSummary($developer->id, 'INR');

        $withdrawals = WithdrawalRequest::where('developer_id', $developer->id)
            ->with(['payoutAccount', 'latestTransaction'])
            ->latest()
            ->paginate(15);

        $payoutAccounts = DeveloperPayoutAccount::where('developer_id', $developer->id)->latest()->get();

        return view('developer.withdrawals.index', compact('developer', 'summary', 'withdrawals', 'payoutAccounts'));
    }

    public function create()
    {
        $developer = Auth::guard('test')->user();
        $summary = $this->balanceService->getBalanceSummary($developer->id, 'INR');
        $payoutAccounts = DeveloperPayoutAccount::where('developer_id', $developer->id)
            ->where('verification_status', 'verified')
            ->latest()
            ->get();

        return view('developer.withdrawals.create', compact('developer', 'summary', 'payoutAccounts'));
    }

    public function store(Request $request)
    {
        $developer = Auth::guard('test')->user();

        $validated = $request->validate([
            'amount' => 'required|numeric|min:1',
            'currency' => 'required|string|in:INR,USD',
            'payout_account_id' => 'required|integer|exists:developer_payout_accounts,id',
        ]);

        try {
            $withdrawal = $this->balanceService->createWithdrawalRequest(
                $developer,
                (float) $validated['amount'],
                $validated['currency'],
                (int) $validated['payout_account_id']
            );

            return redirect()->route('developer.withdrawals.show', $withdrawal->id)
                ->with('success', "Withdrawal request {$withdrawal->withdrawal_number} submitted for admin approval.");
        } catch (Exception $e) {
            return back()->withInput()->withErrors(['amount' => $e->getMessage()]);
        }
    }

    public function show($id)
    {
        $developer = Auth::guard('test')->user();

        $withdrawal = WithdrawalRequest::where('id', $id)
            ->where('developer_id', $developer->id)
            ->with(['payoutAccount', 'payoutTransactions', 'admin'])
            ->firstOrFail();

        return view('developer.withdrawals.show', compact('developer', 'withdrawal'));
    }

    public function storePayoutAccount(Request $request)
    {
        $developer = Auth::guard('test')->user();

        $validated = $request->validate([
            'account_holder_name' => 'required|string|max:150',
            'account_type' => 'required|in:bank_account,vpa',
            'account_number_or_vpa' => 'required|string|min:4|max:80',
            'ifsc_or_routing' => 'nullable|string|max:40',
        ]);

        $raw = trim($validated['account_number_or_vpa']);
        $masked = $validated['account_type'] === 'vpa'
            ? substr($raw, 0, 2) . '****' . strstr($raw, '@')
            : 'XXXX-' . substr($raw, -4);

        DeveloperPayoutAccount::create([
            'developer_id' => $developer->id,
            'provider' => 'razorpayx',
            'account_holder_name' => $validated['account_holder_name'],
            'account_type' => $validated['account_type'],
            'masked_account_reference' => $masked,
            'encrypted_account_reference' => $raw,
            'ifsc_or_routing' => $validated['ifsc_or_routing'] ?? null,
            'verification_status' => 'verified',
            'is_default' => true,
        ]);

        return back()->with('success', 'Payout account saved securely.');
    }
}
