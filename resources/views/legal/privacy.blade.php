@extends('layouts.app')

@section('title', 'Privacy Policy | DevMarket Lite')
@section('meta_description', 'Learn how DevMarket Lite collects, uses, stores, and protects your account, project, payment, messaging, and browsing data.')

@section('content')
<link rel="stylesheet" href="{{ asset('assets/css/legal/privacy.css') }}">
<div class="container py-3 py-md-5 px-2 px-md-3" style="max-width: 1180px;">
    <div class="mb-3 mb-md-4 pb-2 pb-md-3 border-bottom">
        <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-2">Legal Documentation</span>
        <h1 class="fw-bold display-6 mb-2">Privacy Policy</h1>
        <p class="text-muted mb-0">Last Updated: <strong>{{ $lastUpdated }}</strong></p>
    </div>

    <div class="alert alert-light border small text-muted mb-1 mb-md-4 p-2 p-md-3" role="note">
        <strong>Notice:</strong> This Privacy Policy describes DevMarket Lite's current data practices in this environment. Please have a qualified legal professional review it before any public or commercial production launch.
    </div>

    <div class="row g-2 g-md-4 mt-0">
        <aside class="col-lg-3 mt-2 mt-lg-0">
            <nav class="card border-0 shadow-sm legal-toc-sticky" aria-label="Table of Contents">
                <div class="card-body p-3">
                    <h2 class="h6 fw-bold text-uppercase text-muted mb-3">Table of Contents</h2>
                    <ol class="list-unstyled small mb-0 d-flex flex-column gap-2">
                        <li><a href="#privacy-1" class="text-decoration-none">1. Introduction</a></li>
                        <li><a href="#privacy-2" class="text-decoration-none">2. Information We Collect</a></li>
                        <li><a href="#privacy-3" class="text-decoration-none">3. Account &amp; Profile Data</a></li>
                        <li><a href="#privacy-4" class="text-decoration-none">4. Project &amp; Upload Data</a></li>
                        <li><a href="#privacy-5" class="text-decoration-none">5. Payment Information</a></li>
                        <li><a href="#privacy-6" class="text-decoration-none">6. Wishlist &amp; Browsing Data</a></li>
                        <li><a href="#privacy-7" class="text-decoration-none">7. Messaging &amp; Notifications</a></li>
                        <li><a href="#privacy-8" class="text-decoration-none">8. Cookies &amp; Sessions</a></li>
                        <li><a href="#privacy-9" class="text-decoration-none">9. Third-Party Services</a></li>
                        <li><a href="#privacy-10" class="text-decoration-none">10. Storage &amp; Security</a></li>
                        <li><a href="#privacy-11" class="text-decoration-none">11. Data Retention</a></li>
                        <li><a href="#privacy-12" class="text-decoration-none">12. Data Sharing</a></li>
                        <li><a href="#privacy-13" class="text-decoration-none">13. Your Privacy Rights</a></li>
                        <li><a href="#privacy-14" class="text-decoration-none">14. Account &amp; Data Deletion</a></li>
                        <li><a href="#privacy-15" class="text-decoration-none">15. Children's Privacy</a></li>
                        <li><a href="#privacy-16" class="text-decoration-none">16. Policy Updates</a></li>
                        <li><a href="#privacy-17" class="text-decoration-none">17. Contact Information</a></li>
                    </ol>
                </div>
            </nav>
        </aside>

        <article class="col-lg-9">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-3 p-md-5 d-flex flex-column gap-4" style="line-height: 1.75;">
                    <section id="privacy-1">
                        <h2 class="h5 fw-bold">1. Introduction</h2>
                        <p class="mb-0">DevMarket Lite respects your privacy. This policy explains what information we collect, why we collect it, which third-party integrations process it, and the controls available to Guests, Buyers, and Developers.</p>
                    </section>

                    <section id="privacy-2">
                        <h2 class="h5 fw-bold">2. Information Collected</h2>
                        <p class="mb-0">We collect information you provide directly (such as registration details, profile updates, project listings, reviews, messages, and payout account references) as well as operational data generated when you use the marketplace (such as orders, download logs, notifications, and AI chat history).</p>
                    </section>

                    <section id="privacy-3">
                        <h2 class="h5 fw-bold">3. Account and Profile Information</h2>
                        <p class="mb-0">Depending on your registration method, we store your name, email address, phone number, role (Buyer or Developer), hashed password, and optional profile details. If you sign in with Google, we receive basic identity information authorized by Google OAuth.</p>
                    </section>

                    <section id="privacy-4">
                        <h2 class="h5 fw-bold">4. Project and File Upload Information</h2>
                        <p class="mb-0">Developers upload project metadata, thumbnails, gallery images, documentation, and source-code ZIP archives. Uploaded ZIP archives are analyzed using deterministic rule-based manifest scanning (<code>ProjectTechnologyDetector</code>) and, when an external AI provider is configured, metadata-level classification (<code>AiTechnologyAnalyzer</code>). Uploaded project source code is never executed on our servers.</p>
                    </section>

                    <section id="privacy-5">
                        <h2 class="h5 fw-bold">5. Payment Processing Information</h2>
                        <p class="mb-0">Payments are processed via Razorpay. DevMarket Lite stores order records, payment provider references, amounts, currencies, and verification statuses. We do not store full payment card numbers or UPI PINs. For Developer withdrawals, sensitive payout destination references are encrypted at rest and displayed in masked form in the interface.</p>
                    </section>

                    <section id="privacy-6">
                        <h2 class="h5 fw-bold">6. Wishlist and Browsing-Related Information</h2>
                        <p class="mb-0">When signed in as a Buyer, we store your saved wishlist items. We also store currency/region preferences and, if you use the Devora AI assistant, your conversation history and minimal non-sensitive page context (such as the current approved project slug).</p>
                    </section>

                    <section id="privacy-7">
                        <h2 class="h5 fw-bold">7. Messaging and Notifications</h2>
                        <p class="mb-0">Messages exchanged between Buyers and Developers and system notifications (such as order updates, project approvals, category suggestions, and withdrawal status alerts) are stored in the database so authorized users can view them in their dashboards and notification centers.</p>
                    </section>

                    <section id="privacy-8">
                        <h2 class="h5 fw-bold">8. Cookies and Sessions</h2>
                        <p class="mb-0">DevMarket Lite uses essential cookies and server-side sessions to maintain authentication state, CSRF protection, currency preferences, and guest AI chat session ownership.</p>
                    </section>

                    <section id="privacy-9">
                        <h2 class="h5 fw-bold">9. Third-Party Services</h2>
                        <ul class="mb-0">
                            <li><strong>Razorpay:</strong> Processes buyer checkout payments and webhook verification (and payout provider integrations when enabled).</li>
                            <li><strong>Backblaze B2:</strong> Provides private cloud object storage for direct multipart ZIP uploads and secure archive retrieval.</li>
                            <li><strong>Google OAuth:</strong> Supports optional Google Sign-In authentication.</li>
                            <li><strong>Google Gemini API:</strong> Powers the optional Devora AI marketplace assistant when configured. Prompts and authorized tool outputs are sent to Gemini to generate replies.</li>
                            <li><strong>Email / Mail Providers:</strong> Used for transactional emails such as registration OTP verification where configured.</li>
                        </ul>
                    </section>

                    <section id="privacy-10">
                        <h2 class="h5 fw-bold">10. Data Storage and Security</h2>
                        <p class="mb-0">We apply role-based access controls, separate authentication guards, CSRF protection, encrypted payout account references, server-side payment signature verification, and private storage access controls to protect user data. No system can guarantee absolute security, so please use strong passwords and protect your account.</p>
                    </section>

                    <section id="privacy-11">
                        <h2 class="h5 fw-bold">11. Data Retention</h2>
                        <p class="mb-0">We retain user accounts, orders, payment records, earnings ledgers, messages, notifications, uploaded projects, download logs, AI conversations, and security logs for as long as needed to operate the marketplace, preserve audit trails, and comply with legal obligations. Specific fixed retention periods are not yet automated and should be defined by the platform administrator prior to production launch. Users may delete their own AI chat conversations through the assistant interface.</p>
                    </section>

                    <section id="privacy-12">
                        <h2 class="h5 fw-bold">12. Data Sharing</h2>
                        <p class="mb-0">We do not sell your personal data. Information is shared only with third-party service providers necessary to operate the platform (listed in Section 9), between Buyers and Developers as needed to fulfill orders or support inquiries, or when required by law.</p>
                    </section>

                    <section id="privacy-13">
                        <h2 class="h5 fw-bold">13. User Privacy Rights</h2>
                        <p class="mb-0">Depending on your jurisdiction, you may have the right to access, correct, or request deletion of your personal information. You can update core profile details directly from your account Profile page.</p>
                    </section>

                    <section id="privacy-14">
                        <h2 class="h5 fw-bold">14. Account and Data Deletion Requests</h2>
                        <p class="mb-0">To request account or personal data deletion, contact the DevMarket Lite platform administrator. Certain transactional records (such as paid orders or financial ledger entries) may be retained where required for accounting, fraud prevention, or legal obligations.</p>
                    </section>

                    <section id="privacy-15">
                        <h2 class="h5 fw-bold">15. Children's Privacy and Eligibility</h2>
                        <p class="mb-0">DevMarket Lite is not intended for children under the age of 13 (or the minimum age required by applicable law in your jurisdiction). We do not knowingly collect personal information from children.</p>
                    </section>

                    <section id="privacy-16">
                        <h2 class="h5 fw-bold">16. Policy Updates</h2>
                        <p class="mb-0">We may update this Privacy Policy as platform features or legal requirements change. The &ldquo;Last Updated&rdquo; date at the top of this page reflects the latest revision.</p>
                    </section>

                    <section id="privacy-17">
                        <h2 class="h5 fw-bold">17. Contact Information</h2>
                        <p class="mb-0">For privacy questions or data requests, please contact the DevMarket Lite platform administrator through the website's support or messaging channels.</p>
                    </section>
                </div>
            </div>
        </article>
    </div>
</div>
@endsection
