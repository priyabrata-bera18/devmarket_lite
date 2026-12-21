@extends('admin.layouts.app')

@section('title', 'Review Withdrawal | Admin Control Center')

@section('content')
<div class="container-fluid py-4 px-lg-4" style="max-width: 960px;">
    <a href="{{ route('admin.withdrawals.index') }}" class="text-decoration-none small">&larr; Back to Withdrawals</a>
    <div class="d-flex justify-content-between align-items-center mt-2 mb-4">
        <h1 class="h3 fw-bold mb-0">{{ $withdrawal->withdrawal_number }}</h1>
        <span class="badge bg-primary-subtle text-primary px-3 py-2 rounded-pill">{{ ucfirst($withdrawal->status) }}</span>
    </div>

    <div class="card border shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-4"><div class="small text-secondary">Developer</div><div class="fw-semibold">{{ $withdrawal->developer?->name }}</div><div class="small text-secondary">{{ $withdrawal->developer?->email }}</div></div>
                <div class="col-md-4"><div class="small text-secondary">Requested Amount</div><div class="fw-bold fs-5">{{ $withdrawal->currency }} {{ number_format((float) $withdrawal->amount, 2) }}</div></div>
                <div class="col-md-4"><div class="small text-secondary">Payout Account</div><div class="fw-semibold">{{ $withdrawal->payoutAccount?->account_holder_name }} ({{ $withdrawal->payoutAccount?->masked_account_reference }})</div></div>
            </div>

            <div class="mt-4 d-flex flex-wrap gap-2">
                @if($withdrawal->status === 'pending')
                    <form method="POST" action="{{ route('admin.withdrawals.approve', $withdrawal->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold">Approve Request</button>
                    </form>
                    <form method="POST" action="{{ route('admin.withdrawals.reject', $withdrawal->id) }}" class="d-flex gap-2">
                        @csrf
                        <input type="text" name="rejection_reason" class="form-control form-control-sm" placeholder="Rejection reason..." required>
                        <button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold">Reject</button>
                    </form>
                @elseif($withdrawal->status === 'approved')
                    <form method="POST" action="{{ route('admin.withdrawals.process', $withdrawal->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-primary rounded-pill px-4 fw-semibold">Initiate Payout ({{ strtoupper(config('services.razorpay_payout.mode', 'sandbox')) }})</button>
                    </form>
                @endif

                @php
                    $latestSandboxTx = $withdrawal->payoutTransactions
                        ->where('provider', 'sandbox')
                        ->sortByDesc('id')
                        ->first();
                    $canSimulateSandbox = config('services.razorpay_payout.mode', 'sandbox') === 'sandbox'
                        && $withdrawal->status === 'processing'
                        && $latestSandboxTx
                        && str_starts_with((string) $latestSandboxTx->provider_payout_id, 'pout_sbx_');
                @endphp

                @if($canSimulateSandbox)
                    <div class="mt-3 p-3 rounded-3 border bg-light">
                        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                            <div>
                                <div class="fw-semibold small text-dark">Sandbox Payout Simulation</div>
                                <div class="small text-secondary">
                                    Provider: <span class="fw-semibold text-uppercase">{{ $latestSandboxTx->provider }}</span>
                                    · Payout ID: <span class="font-monospace">{{ $latestSandboxTx->provider_payout_id }}</span>
                                    · Status: <span class="badge bg-info-subtle text-info-emphasis border">{{ ucfirst($latestSandboxTx->status) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-2">
                            <form method="POST" action="{{ route('admin.withdrawals.simulate-sandbox', $withdrawal->id) }}" class="dm-sandbox-sim-form" data-title="Simulate Sandbox Success" data-message="Simulate a successful sandbox payout (payout.processed)?" data-type="success" data-confirm-text="Simulate Success">
                                @csrf
                                <input type="hidden" name="outcome" value="processed">
                                <button type="submit" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold">Simulate Success</button>
                            </form>
                            <form method="POST" action="{{ route('admin.withdrawals.simulate-sandbox', $withdrawal->id) }}" class="dm-sandbox-sim-form" data-title="Simulate Sandbox Failure" data-message="Simulate a failed sandbox payout (payout.failed) and release reserved balance?" data-type="danger" data-confirm-text="Simulate Failure">
                                @csrf
                                <input type="hidden" name="outcome" value="failed">
                                <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3 fw-semibold">Simulate Failure</button>
                            </form>
                        </div>
                        <script>
                            document.querySelectorAll('.dm-sandbox-sim-form').forEach((form) => {
                                form.addEventListener('submit', async function (e) {
                                    if (form.dataset.confirmed === '1') return;
                                    e.preventDefault();
                                    const ok = window.dmConfirm
                                        ? await window.dmConfirm({
                                            title: form.dataset.title,
                                            message: form.dataset.message,
                                            type: form.dataset.type || 'primary',
                                            confirmText: form.dataset.confirmText || 'Confirm',
                                            cancelText: 'Cancel',
                                        })
                                        : true;
                                    if (ok) {
                                        form.dataset.confirmed = '1';
                                        form.submit();
                                    }
                                });
                            });
                        </script>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
