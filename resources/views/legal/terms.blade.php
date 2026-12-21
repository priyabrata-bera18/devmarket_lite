@extends('layouts.app')

@section('title', 'Terms of Service | DevMarket Lite')
@section('meta_description', 'Read the Terms of Service governing your use of the DevMarket Lite digital software marketplace as a guest, buyer, or developer.')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/legal/terms.css') }}">
<div class="container py-3 py-md-5 px-2 px-md-3" style="max-width: 1180px;">
    <div class="mb-3 mb-md-4 pb-2 pb-md-3 border-bottom">
        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-2">Legal Documentation</span>
        <h1 class="fw-bold display-6 mb-2">Terms of Service</h1>
        <p class="text-muted mb-0">Last Updated: <strong>{{ $lastUpdated }}</strong></p>
    </div>

    <div class="alert alert-light border small text-muted mb-1 mb-md-4 p-2 p-md-3" role="note">
        <strong>Notice:</strong> This document is provided for informational purposes to reflect DevMarket Lite's current marketplace architecture and workflows. Please have a qualified legal professional review these terms before any public or commercial production launch.
    </div>

    <div class="row g-2 g-md-4 mt-0">
        <aside class="col-lg-3 mt-2 mt-lg-0">
            <nav class="card border-0 shadow-sm legal-toc-sticky" aria-label="Table of Contents">
                <div class="card-body p-3">
                    <h2 class="h6 fw-bold text-uppercase text-muted mb-3">Table of Contents</h2>
                    <ol class="list-unstyled small mb-0 d-flex flex-column gap-2">
                        <li><a href="#section-1" class="text-decoration-none">1. Introduction &amp; Acceptance</a></li>
                        <li><a href="#section-2" class="text-decoration-none">2. Eligibility &amp; Accounts</a></li>
                        <li><a href="#section-3" class="text-decoration-none">3. Buyer Responsibilities</a></li>
                        <li><a href="#section-4" class="text-decoration-none">4. Developer Responsibilities</a></li>
                        <li><a href="#section-5" class="text-decoration-none">5. Project Submission &amp; Moderation</a></li>
                        <li><a href="#section-6" class="text-decoration-none">6. Ownership &amp; Licensing</a></li>
                        <li><a href="#section-7" class="text-decoration-none">7. Pricing &amp; Currency</a></li>
                        <li><a href="#section-8" class="text-decoration-none">8. Payment Processing</a></li>
                        <li><a href="#section-9" class="text-decoration-none">9. Digital Downloads</a></li>
                        <li><a href="#section-10" class="text-decoration-none">10. Refunds &amp; Cancellations</a></li>
                        <li><a href="#section-11" class="text-decoration-none">11. Prohibited Activities</a></li>
                        <li><a href="#section-12" class="text-decoration-none">12. Intellectual Property</a></li>
                        <li><a href="#section-13" class="text-decoration-none">13. Suspension &amp; Termination</a></li>
                        <li><a href="#section-14" class="text-decoration-none">14. Platform Availability</a></li>
                        <li><a href="#section-15" class="text-decoration-none">15. Limitation of Liability</a></li>
                        <li><a href="#section-16" class="text-decoration-none">16. Disputes &amp; Governing Law</a></li>
                        <li><a href="#section-17" class="text-decoration-none">17. Contact Information</a></li>
                    </ol>
                </div>
            </nav>
        </aside>

        <article class="col-lg-9">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-3 p-md-5 d-flex flex-column gap-4" style="line-height: 1.75;">
                    <section id="section-1">
                        <h2 class="h5 fw-bold">1. Introduction and Acceptance of Terms</h2>
                        <p class="mb-0">Welcome to DevMarket Lite, a digital software and source-code marketplace connecting Buyers with Developers. By accessing, browsing, registering for, or transacting on DevMarket Lite, you agree to be bound by these Terms of Service and our <a href="{{ route('legal.privacy') }}">Privacy Policy</a>.</p>
                    </section>

                    <section id="section-2">
                        <h2 class="h5 fw-bold">2. Eligibility and Account Registration</h2>
                        <p class="mb-0">Users may register as a <strong>Buyer</strong> or a <strong>Developer</strong> using email/OTP verification or Google Sign-In. You agree to provide accurate information, maintain the confidentiality of your credentials, and remain responsible for all activity occurring under your account.</p>
                    </section>

                    <section id="section-3">
                        <h2 class="h5 fw-bold">3. Buyer Responsibilities</h2>
                        <p class="mb-0">Buyers agree to review project descriptions, technology requirements, categories, and available previews/demos before purchasing. Buyers may download purchased source code only for their own authorized account and may not share, leak, or redistribute private download links or archives.</p>
                    </section>

                    <section id="section-4">
                        <h2 class="h5 fw-bold">4. Developer Responsibilities</h2>
                        <p class="mb-0">Developers represent that every project archive, thumbnail, gallery image, and documentation file they upload is original or properly licensed, free from malicious code, and accurately described. Developers are responsible for keeping their payout account information accurate and up to date.</p>
                    </section>

                    <section id="section-5">
                        <h2 class="h5 fw-bold">5. Project Submission and Moderation</h2>
                        <p class="mb-0">Submitted projects undergo administrative review and automated rule-based technology detection before appearing publicly in the marketplace. DevMarket Lite may approve, reject, or request updates to listings that do not meet quality, documentation, taxonomy, or security standards.</p>
                    </section>

                    <section id="section-6">
                        <h2 class="h5 fw-bold">6. Project Ownership and Software Licensing</h2>
                        <p class="mb-0">Unless explicitly stated otherwise by the Developer on a listing, purchasing a project grants the Buyer a non-exclusive, non-transferable license to download, modify, customize, and use the delivered source code for personal or commercial end projects. Ownership of the underlying original work remains with the Developer. Redistribution, sublicensing, leaking, or reselling the marketplace package as a competing template, kit, or listing is prohibited. Third-party open-source libraries and dependencies included inside a project remain governed by their respective licenses.</p>
                    </section>

                    <section id="section-7">
                        <h2 class="h5 fw-bold">7. Pricing, Commission, and Developer Earnings</h2>
                        <p class="mb-0">Listing prices are set in the project's configured currency and displayed with user-selected currency preferences where supported. Authoritative checkout totals are calculated server-side. For completed third-party sales, the platform distinguishes between <strong>gross sales</strong>, the configurable marketplace commission (currently <strong>{{ number_format($commissionRate, 2) }}%</strong>), and <strong>net developer earnings</strong> recorded in the developer earnings ledger. Self-purchases do not generate developer earnings. Developer withdrawal requests require manual administrative approval; approval alone does not constitute completed payout settlement, and live automated RazorpayX bank/UPI payouts are not currently active in this local environment (sandbox mode only).</p>
                    </section>

                    <section id="section-8">
                        <h2 class="h5 fw-bold">8. Payment Processing and Verification</h2>
                        <p class="mb-0">Online checkout payments are processed through Razorpay (test mode in local development; production mode when configured). Orders are marked paid only after server-side payment signature verification or verified Razorpay webhooks. <strong>DevMarket Lite does not operate an escrow service</strong> and does not hold buyer funds in escrow prior to delivery.</p>
                    </section>

                    <section id="section-9">
                        <h2 class="h5 fw-bold">9. Digital Downloads and Purchase Access</h2>
                        <p class="mb-0">Source code packages are stored in private storage (Backblaze B2 or local private disk) and delivered digitally only to Buyers with verified paid orders. Public storage paths and direct bucket URLs are not exposed. Download entitlement and download history are tracked per buyer and order for security and access control.</p>
                    </section>

                    <section id="section-10">
                        <h2 class="h5 fw-bold">10. Refund and Cancellation Policy</h2>
                        <p class="mb-0">Because DevMarket Lite delivers downloadable digital source code, ordinary change-of-mind refunds may be restricted once source code has been downloaded. Cancellations prior to download and refund requests involving duplicate payments, fraudulent transactions, corrupted/defective archives, or materially misrepresented listings are reviewed on a case-by-case basis. Nothing in these terms prohibits valid refunds or waives applicable statutory consumer rights.</p>
                    </section>

                    <section id="section-11">
                        <h2 class="h5 fw-bold">11. Prohibited Activities</h2>
                        <ul class="mb-0">
                            <li>Uploading malware, backdoors, stolen code, or unauthorized copyrighted material.</li>
                            <li>Attempting to bypass authentication, authorization, payment verification, or download restrictions.</li>
                            <li>Submitting fraudulent reviews, fake orders, or abusing platform messaging and AI assistant limits.</li>
                            <li>Scraping, exploiting, or interfering with platform infrastructure or storage endpoints.</li>
                        </ul>
                    </section>

                    <section id="section-12">
                        <h2 class="h5 fw-bold">12. Intellectual Property Rights</h2>
                        <p class="mb-0">The DevMarket Lite name, branding, interface design, and platform code belong to DevMarket Lite. Developers retain rights to their original uploaded projects, subject to the license granted to DevMarket Lite to host, scan, review, and display the listing.</p>
                    </section>

                    <section id="section-13">
                        <h2 class="h5 fw-bold">13. Account Suspension and Termination</h2>
                        <p class="mb-0">DevMarket Lite may suspend or terminate accounts that violate these Terms, engage in fraudulent or abusive conduct, or pose security risks to other users or the platform.</p>
                    </section>

                    <section id="section-14">
                        <h2 class="h5 fw-bold">14. Platform Availability and Limitations</h2>
                        <p class="mb-0">The marketplace is provided on an &ldquo;as is&rdquo; and &ldquo;as available&rdquo; basis. We do not guarantee uninterrupted, error-free availability of third-party payment, authentication, storage, or AI services.</p>
                    </section>

                    <section id="section-15">
                        <h2 class="h5 fw-bold">15. Limitation of Liability</h2>
                        <p class="mb-0">To the fullest extent permitted by law, DevMarket Lite is not liable for indirect, incidental, or consequential damages arising from the use of purchased third-party source code, developer-provided demos, or temporary service interruptions.</p>
                    </section>

                    <section id="section-16">
                        <h2 class="h5 fw-bold">16. Dispute Resolution and Governing Law</h2>
                        <p class="mb-0">Users are encouraged to first contact DevMarket Lite support or use in-platform messaging to resolve order or listing issues. Formal governing law and jurisdiction details should be finalized by the platform operator prior to commercial launch.</p>
                    </section>

                    <section id="section-17">
                        <h2 class="h5 fw-bold">17. Contact Information</h2>
                        <p class="mb-0">For questions regarding these Terms of Service, please contact the DevMarket Lite platform administrator through the website's support or messaging channels.</p>
                    </section>
                </div>
            </div>
        </article>
    </div>
</div>
@endsection
