@extends('layouts.app')

@section('title', 'Checkout — ' . ($project->title ?? 'Project') . ' | DevMarket Lite')

@push('styles')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<style>
    .dm-checkout-page {
        background: #f8fafc;
        min-height: 75vh;
        padding: 32px 0 64px 0;
        font-family: "Plus Jakarta Sans", -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
    }
    .dm-checkout-layout {
        display: grid;
        grid-template-columns: minmax(0, 1.75fr) minmax(300px, 1fr);
        gap: 28px;
        align-items: start;
    }
    .dm-checkout-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 22px;
        padding: 24px;
        box-shadow: 0 10px 30px -10px rgba(15, 23, 42, 0.06);
    }
    .dm-checkout-project-row {
        display: flex;
        gap: 18px;
        align-items: center;
    }
    .dm-checkout-thumb {
        width: 160px;
        aspect-ratio: 16 / 9;
        border-radius: 12px;
        overflow: hidden;
        background: #0f172a;
        flex-shrink: 0;
    }
    .dm-checkout-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
        display: block;
    }
    .dm-checkout-notice {
        background: #eef2ff;
        border: 1px solid #c7d2fe;
        color: #3730a3;
        border-radius: 14px;
        padding: 14px 16px;
        font-size: 0.88rem;
        line-height: 1.5;
    }
    @media (max-width: 991px) {
        .dm-checkout-layout {
            grid-template-columns: minmax(0, 1fr);
        }
    }
    @media (max-width: 575px) {
        .dm-checkout-project-row {
            flex-direction: column;
            align-items: flex-start;
        }
        .dm-checkout-thumb {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
@php
    $curr = strtoupper($project->currency ?? 'INR');
    $symbol = match($curr) {
        'INR' => '₹',
        'USD' => '$',
        'EUR' => '€',
        'GBP' => '£',
        'AED' => 'AED ',
        'AUD' => 'A$',
        'CAD' => 'CA$',
        'SGD' => 'S$',
        'JPY' => '¥',
        default => $curr . ' '
    };
    $priceVal = (float) ($project->price ?? 0);
    $formattedPrice = fmod($priceVal, 1.0) !== 0.0 ? number_format($priceVal, 2) : number_format($priceVal, 0);
    $thumbUrl = $project->thumbnail_url;
@endphp

<div class="dm-checkout-page">
    <div class="container-xl">
        <div class="mb-4">
            <a href="{{ route('project.show', $project->slug) }}" class="text-decoration-none text-secondary fw-semibold small">
                <i class="bi bi-arrow-left me-1" aria-hidden="true"></i> Back to Project Details
            </a>
            <h1 class="h3 fw-bold text-dark mt-2 mb-1">Checkout</h1>
            <p class="text-secondary small mb-0">Review your selected software project and create a pending order.</p>
        </div>

        <div class="dm-checkout-layout">
            <!-- Left Column: Project & Order Details -->
            <div class="d-flex flex-column gap-4">
                <div class="dm-checkout-card">
                    <h2 class="h6 fw-bold text-uppercase text-secondary mb-3">Project Details</h2>
                    <div class="dm-checkout-project-row">
                        <div class="dm-checkout-thumb">
                            @if($thumbUrl)
                                <img src="{{ $thumbUrl }}" alt="{{ $project->title }}">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-white-50 fw-bold">&lt;/&gt;</div>
                            @endif
                        </div>
                        <div class="min-w-0">
                            <span class="badge bg-light text-primary border mb-2">
                                {{ $project->category?->name ?? 'Software Project' }}
                            </span>
                            <h3 class="h5 fw-bold text-dark mb-1">{{ $project->title }}</h3>
                            <p class="text-secondary small mb-2">
                                Developer: <strong>{{ $project->developer?->name ?? 'Verified Developer' }}</strong>
                            </p>
                            <div class="fw-bold text-dark">
                                {{ $symbol }}{{ $formattedPrice }} <span class="text-secondary small fw-normal">({{ $curr }})</span>
                            </div>
                        </div>
                    </div>
                </div>

                @if($existingPendingOrder)
                    <div class="dm-checkout-card border-primary-subtle">
                        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                            <h2 class="h6 fw-bold text-dark mb-0">
                                <i class="bi bi-receipt text-primary me-1" aria-hidden="true"></i>
                                Pending Order Created
                            </h2>
                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-1 rounded-pill">
                                Status: {{ ucfirst($existingPendingOrder->status) }}
                            </span>
                        </div>
                        <dl class="row mb-0 small">
                            <dt class="col-sm-4 text-secondary">Order Number</dt>
                            <dd class="col-sm-8 fw-bold text-dark">{{ $existingPendingOrder->order_number }}</dd>

                            <dt class="col-sm-4 text-secondary">Amount</dt>
                            <dd class="col-sm-8 fw-bold text-dark">{{ $symbol }}{{ number_format((float)$existingPendingOrder->subtotal_amount, 2) }} ({{ $existingPendingOrder->currency }})</dd>

                            <dt class="col-sm-4 text-secondary">Created At</dt>
                            <dd class="col-sm-8 text-dark mb-0">{{ $existingPendingOrder->created_at?->format('M d, Y h:i A') }}</dd>
                        </dl>
                    </div>
                @endif

                <div class="dm-checkout-notice">
                    <i class="bi bi-info-circle-fill me-2" aria-hidden="true"></i>
                    <strong>Payment processing will be available after Razorpay integration.</strong>
                    Orders created here remain in <code>pending</code> status until server-verified payment is enabled in Stage 4.
                </div>
            </div>

            <!-- Right Column: Order Summary -->
            <aside class="dm-checkout-card">
                <h2 class="h5 fw-bold text-dark mb-3">Order Summary</h2>

                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <span class="text-secondary small">Project License</span>
                    <span class="fw-semibold text-dark">{{ $symbol }}{{ $formattedPrice }}</span>
                </div>
                <div class="d-flex justify-content-between align-items-center py-3">
                    <span class="fw-bold text-dark">Total ({{ $curr }})</span>
                    <span class="h4 fw-black text-dark mb-0">{{ $symbol }}{{ $formattedPrice }}</span>
                </div>

                @if($existingPendingOrder)
                    <button type="button"
                            id="dmPayWithRazorpayBtn"
                            data-initiate-url="{{ route('payments.razorpay.initiate', $existingPendingOrder->order_number) }}"
                            data-verify-url="{{ route('payments.razorpay.verify') }}"
                            data-order-number="{{ $existingPendingOrder->order_number }}"
                            data-project-title="{{ $project->title }}"
                            class="btn btn-dark w-100 rounded-pill py-2 fw-bold">
                        Pay with Razorpay (Test Mode)
                    </button>
                    <div id="dmRazorpayStatusBox" class="mt-3 d-none"></div>
                @else
                    <form action="{{ route('checkout.store', $project->slug) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-dark w-100 rounded-pill py-2 fw-bold">
                            Proceed to Payment
                        </button>
                    </form>
                @endif

                <p class="text-secondary small mt-3 mb-0 text-center">
                    Prices are verified server-side from the marketplace catalog.
                </p>
            </aside>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const payBtn = document.getElementById('dmPayWithRazorpayBtn');
    const statusBox = document.getElementById('dmRazorpayStatusBox');
    if (!payBtn) return;

    function showStatus(type, html) {
        if (!statusBox) return;
        statusBox.className = 'mt-3 alert alert-' + type + ' small mb-0';
        statusBox.innerHTML = html;
    }

    payBtn.addEventListener('click', async function () {
        if (payBtn.disabled) return;
        payBtn.disabled = true;
        const originalText = payBtn.textContent;
        payBtn.textContent = 'Initializing Razorpay...';
        showStatus('info', 'Creating secure Razorpay test order...');

        try {
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const initRes = await fetch(payBtn.dataset.initiateUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf
                }
            });
            const initData = await initRes.json();
            if (!initRes.ok || !initData.success) {
                throw new Error(initData.message || 'Unable to initiate payment.');
            }

            const options = {
                key: initData.key_id,
                amount: initData.amount,
                currency: initData.currency,
                name: 'DevMarket Lite',
                description: payBtn.dataset.projectTitle || 'Software License',
                order_id: initData.razorpay_order_id,
                prefill: initData.prefill || {},
                theme: { color: '#4f46e5' },
                handler: async function (response) {
                    showStatus('info', 'Verifying payment signature on server...');
                    try {
                        const verifyRes = await fetch(payBtn.dataset.verifyUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': csrf
                            },
                            body: JSON.stringify({
                                order_number: initData.order_number,
                                razorpay_order_id: response.razorpay_order_id,
                                razorpay_payment_id: response.razorpay_payment_id,
                                razorpay_signature: response.razorpay_signature
                            })
                        });
                        const verifyData = await verifyRes.json();
                        if (!verifyRes.ok || !verifyData.success) {
                            throw new Error(verifyData.message || 'Payment verification failed.');
                        }
                        showStatus('success', '<strong>Payment verified!</strong> Order ' + verifyData.order_number + ' is now paid.');
                        payBtn.textContent = 'Payment Completed';
                    } catch (err) {
                        showStatus('danger', (err.message || 'Verification failed.') + ' You can retry safely.');
                        payBtn.disabled = false;
                        payBtn.textContent = originalText;
                    }
                },
                modal: {
                    ondismiss: function () {
                        showStatus('warning', 'Payment window closed. You can retry whenever ready.');
                        payBtn.disabled = false;
                        payBtn.textContent = originalText;
                    }
                }
            };

            const rzp = new Razorpay(options);
            rzp.on('payment.failed', function (resp) {
                showStatus('danger', 'Payment failed: ' + (resp.error?.description || 'Please try again.'));
                payBtn.disabled = false;
                payBtn.textContent = originalText;
            });
            rzp.open();
        } catch (err) {
            showStatus('danger', err.message || 'Could not start Razorpay checkout.');
            payBtn.disabled = false;
            payBtn.textContent = originalText;
        }
    });
});
</script>
@endpush
