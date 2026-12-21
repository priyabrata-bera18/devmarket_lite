<?php

namespace App\Services\AI;

class MarketplaceKnowledgeBase
{
    /**
     * Return all 11 verified static knowledge articles for DevMarket Lite.
     *
     * @return array<string, array{topic: string, title: string, keywords: string[], content: string}>
     */
    public function allTopics(): array
    {
        $commissionRate = (float) config('services.marketplace.commission_rate', 15.00);

        return [
            'platform_overview' => [
                'topic' => 'platform_overview',
                'title' => 'Platform Overview',
                'keywords' => ['devmarket', 'platform', 'overview', 'what is', 'marketplace', 'roles', 'guest', 'buyer', 'developer', 'admin'],
                'content' => 'DevMarket Lite is a software marketplace where developers publish and sell software projects (web, mobile, desktop, APIs, games, WordPress themes/plugins, libraries, and scripts) and buyers purchase verified listings with documentation and source ZIP downloads. Roles include Guest, Buyer, Developer, and Admin.',
            ],
            'buyer_guide' => [
                'topic' => 'buyer_guide',
                'title' => 'Buyer Guide',
                'keywords' => ['buy', 'buyer', 'purchase', 'currency', 'dashboard', 'purchased projects', 'how to buy'],
                'content' => 'Buyers can browse approved projects, filter by category or technology, switch preferred display currency, and purchase projects via Buy Now / Checkout. Verified purchases appear in Buyer Dashboard -> Purchased Projects with full documentation and source ZIP download access.',
            ],
            'developer_guide' => [
                'topic' => 'developer_guide',
                'title' => 'Developer Guide',
                'keywords' => ['sell', 'developer', 'upload', 'create project', 'gallery', 'documentation', 'technical requirements', 'readme', 'pdf'],
                'content' => 'Developers can create and edit project listings with title, category/subcategory, pricing, gallery images, optional Project Demo / Preview URL, source ZIP (local or Backblaze B2), and optional Project Documentation (installation guide, universal technical requirements, README, PDF, user guide, setup video URL, screenshots, known issues).',
            ],
            'project_approval' => [
                'topic' => 'project_approval',
                'title' => 'Project Upload & Approval Process',
                'keywords' => ['approval', 'approve', 'pending', 'rejected', 'review', 'admin review', 'status'],
                'content' => 'Newly submitted or updated developer projects enter pending status for Admin review. Admins review project details and optional documentation before marking a listing approved or rejected. Only approved projects are visible in the public marketplace.',
            ],
            'categories_technologies' => [
                'topic' => 'categories_technologies',
                'title' => 'Categories & Technologies',
                'keywords' => ['category', 'categories', 'subcategory', 'technology', 'technologies', 'stack', 'tech detection', 'filter'],
                'content' => 'DevMarket Lite organizes listings using a two-level approved Category and Subcategory hierarchy alongside an active Technology Catalog. Developers can select technologies, and automated ZIP analysis can also detect project technologies.',
            ],
            'payment_checkout' => [
                'topic' => 'payment_checkout',
                'title' => 'Payment & Checkout Workflow',
                'keywords' => ['payment', 'checkout', 'razorpay', 'order', 'verify', 'webhook', 'price'],
                'content' => 'Checkout creates a pending order using server-side project pricing and snapshots. Payments are processed through Razorpay and verified server-side via payment signature verification and signed webhooks before an order is marked paid.',
            ],
            'download_system' => [
                'topic' => 'download_system',
                'title' => 'Source ZIP Download System',
                'keywords' => ['download', 'zip', 'source code', 'b2', 'backblaze', 'storage', 'documentation center'],
                'content' => 'Project source ZIPs and private documentation files (README, PDF) are stored privately (local storage or Backblaze B2). Only authenticated buyers with a verified paid order can access the Buyer Documentation Center and stream source ZIP downloads.',
            ],
            'commission_earnings' => [
                'topic' => 'commission_earnings',
                'title' => 'Commission & Earnings Calculation',
                'keywords' => ['commission', 'earnings', 'balance', 'net', 'gross', 'fee', 'revenue', 'calculation', 'calculated', 'calculate'],
                'content' => "DevMarket Lite applies a {$commissionRate}% platform commission on eligible paid sales (excluding self-purchases). Net developer earnings equal gross sale amount minus platform commission, tracked in the developer_earnings ledger and summarized by DeveloperBalanceService.",
            ],
            'withdrawals_payouts' => [
                'topic' => 'withdrawals_payouts',
                'title' => 'Withdrawal & Admin Approval Process',
                'keywords' => ['withdraw', 'withdrawal', 'payout', 'bank', 'upi', 'account', 'sandbox', 'razorpayx'],
                'content' => 'Developers can configure a payout account and request a withdrawal up to their available balance. Requests start as pending, require Admin approval, and are then initiated for payout processing (sandbox or configured provider), transitioning to completed, failed, or reversed. Rejected or failed withdrawals release reserved balance.',
            ],
            'reviews_ratings' => [
                'topic' => 'reviews_ratings',
                'title' => 'Reviews & Ratings',
                'keywords' => ['review', 'reviews', 'rating', 'ratings', 'stars', 'moderation', 'comment'],
                'content' => 'Only buyers with a verified paid purchase can submit a 1–5 star rating and optional comment for a project (one review per buyer per project, excluding the project developer). Buyers can edit or delete their own review, and Admins can moderate review visibility.',
            ],
            'support_messaging' => [
                'topic' => 'support_messaging',
                'title' => 'Support & Developer Messaging',
                'keywords' => ['support', 'contact', 'message', 'messages', 'chat', 'help', 'developer contact'],
                'content' => \Illuminate\Support\Facades\Route::has('messages.index')
                    ? 'Buyers can contact developers directly from any approved project details page or via the built-in Messages system (' . route('messages.index') . ').'
                    : 'Buyers can contact developers directly from any approved project details page.',
            ],
        ];
    }

    /**
     * Deterministic keyword/tag-based retrieval for static knowledge.
     *
     * @return array<int, array{topic: string, title: string, content: string, score: int}>
     */
    public function retrieve(string $query, int $limit = 3): array
    {
        $normalized = mb_strtolower(trim($query));
        if ($normalized === '') {
            return [];
        }

        $tokens = preg_split('/[^a-z0-9]+/i', $normalized, -1, PREG_SPLIT_NO_EMPTY) ?: [];
        $scored = [];

        foreach ($this->allTopics() as $article) {
            $score = 0;
            foreach ($article['keywords'] as $kw) {
                $kwLower = mb_strtolower($kw);
                if (preg_match('/\b' . preg_quote($kwLower, '/') . '\b/u', $normalized)) {
                    $score += 4;
                } else {
                    foreach ($tokens as $token) {
                        if (strlen($token) >= 4 && $token === $kwLower) {
                            $score += 2;
                        }
                    }
                }
            }

            if ($score >= 4) {
                $scored[] = [
                    'topic' => $article['topic'],
                    'title' => $article['title'],
                    'content' => $article['content'],
                    'score' => $score,
                ];
            }
        }

        usort($scored, fn (array $a, array $b) => $b['score'] <=> $a['score']);

        return array_slice($scored, 0, max(1, $limit));
    }

    /**
     * Retrieve a specific topic or top matching topics for the get_platform_faq tool.
     */
    public function getByTopic(string $topic): array
    {
        $topics = $this->allTopics();
        $key = mb_strtolower(trim($topic));

        if ($key !== '' && isset($topics[$key])) {
            return ['article' => $topics[$key]];
        }

        if ($key !== '') {
            $matches = $this->retrieve($key, 3);
            if (!empty($matches)) {
                return ['articles' => $matches];
            }
            return [
                'articles' => [],
                'message' => 'No documented DevMarket Lite policy or FAQ article matched that topic.',
            ];
        }

        return [
            'available_topics' => array_keys($topics),
            'articles' => [],
        ];
    }
}
