<?php

namespace Database\Seeders;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $authorId = User::query()->value('id');

        $posts = [
            [
                'author_id' => $authorId,
                'title' => 'Designing Zero-Downtime Payment Pipelines',
                'slug' => 'designing-zero-downtime-payment-pipelines',
                'excerpt' => 'How we structure idempotent webhook consumers, ledger locks, and graceful deployments for high-throughput FinTech clients.',
                'content' => <<<'HTML'
<p>High-volume payment systems fail quietly when <strong>idempotency keys</strong> and database isolation levels are treated as afterthoughts.</p>
<h2>Core Reliability Principles</h2>
<p>In production FinTech workloads, Loftide structures settlement writes around three non-negotiable guarantees:</p>
<ul>
<li><strong>Deterministic idempotency keys</strong> verified before any balance mutation occurs.</li>
<li><strong>Transactional outbox tables</strong> so downstream webhooks never drift from ledger commits.</li>
<li><strong>Expand-and-contract migrations</strong> that allow mid-day releases without locking hot tables.</li>
</ul>
<blockquote><p>If a webhook consumer cannot safely replay the same payload ten times, it is not ready for production money movement.</p></blockquote>
<h3>Idempotent Ledger Pattern</h3>
<pre><code>DB::transaction(function () use ($payload): void {
    $event = WebhookEvent::firstOrCreate(['external_id' => $payload['id']]);
    if ($event->wasRecentlyCreated) {
        LedgerEntry::recordSettlement($payload);
    }
});</code></pre>
<p>Combine this with five-minute automated reconciliation sweeps and dead-letter queue alerts to surface anomalies before merchants notice.</p>
HTML,
                'category' => 'Architecture',
                'tags' => ['Laravel', 'PostgreSQL', 'FinTech', 'Reliability'],
                'cover_image' => null,
                'meta_title' => 'Zero-Downtime Payment Pipelines in Laravel | Loftide',
                'meta_description' => 'Practical patterns for idempotent webhooks, double-entry ledgers, and zero-downtime migrations in production FinTech systems.',
                'status' => PostStatus::Published,
                'published_at' => now()->subDays(2),
            ],
            [
                'author_id' => $authorId,
                'title' => 'Scalable Laravel Queues in Production',
                'slug' => 'scalable-laravel-queues-in-production',
                'excerpt' => 'Partitioning Horizon supervisors, isolating slow third-party webhooks, and keeping transactional emails sub-second.',
                'content' => <<<'HTML'
<p>Putting every background job onto a single <code>default</code> queue is the fastest way to turn a slow CSV export into a delayed password-reset email.</p>
<h2>Baseline Queue Topology</h2>
<p>Across client deployments, we separate workloads by latency tolerance and failure profile:</p>
<ol>
<li><code>mail-critical</code> — OTP, login alerts, and transactional receipts (&lt; 2s SLA).</li>
<li><code>webhooks</code> — external payment and logistics callbacks with exponential backoff.</li>
<li><code>reports</code> — heavy PDF/CSV exports isolated to dedicated low-priority workers.</li>
</ol>
<blockquote><p>Always isolate third-party HTTP calls from internal domain jobs so an upstream outage never starves your core app.</p></blockquote>
<p>Configure explicit <code>$tries</code>, <code>$backoff</code>, and <code>maxExceptions</code> on every job class rather than relying on global worker defaults.</p>
HTML,
                'category' => 'Engineering',
                'tags' => ['Laravel', 'Redis', 'Queues', 'DevOps'],
                'cover_image' => null,
                'meta_title' => null,
                'meta_description' => null,
                'status' => PostStatus::Published,
                'published_at' => now()->subDays(6),
            ],
            [
                'author_id' => $authorId,
                'title' => 'Why We Default to Monolithic Modular Architectures First',
                'slug' => 'why-we-default-to-monolithic-modular-architectures-first',
                'excerpt' => 'Avoiding premature microservices overhead while preserving clean domain boundaries for growing product teams.',
                'content' => <<<'HTML'
<p>Early-stage and mid-market engineering teams rarely suffer from single-node throughput limits — they suffer from <strong>coordination overhead</strong>.</p>
<h2>Enforcing Boundaries Without Network Hops</h2>
<p>Inside a modular Laravel monolith, we isolate each business domain using:</p>
<ul>
<li>Dedicated service classes and typed DTOs for cross-module communication.</li>
<li>Explicit database table ownership with zero cross-domain ad-hoc joins.</li>
<li>Automated architecture tests that verify namespace boundaries on every pull request.</li>
</ul>
<p>Teams ship twice as fast while retaining the freedom to extract a hot path into an independent service only when telemetry truly demands it.</p>
HTML,
                'category' => 'Architecture',
                'tags' => ['Architecture', 'Domain Design', 'Engineering'],
                'cover_image' => null,
                'meta_title' => 'Modular Monoliths for Product Teams | Loftide',
                'meta_description' => 'How Loftide structures modular monoliths to keep delivery fast without sacrificing long-term maintainability.',
                'status' => PostStatus::Published,
                'published_at' => now()->subDays(14),
            ],
            [
                'author_id' => $authorId,
                'title' => 'Multi-Tenant Billing Architecture Notes',
                'slug' => 'multi-tenant-billing-architecture-notes',
                'excerpt' => 'Working draft on seat-based metering, usage rollups, and proration edge cases for B2B SaaS platforms.',
                'content' => <<<'HTML'
<p>Working engineering notes covering recurring B2B SaaS billing primitives before final review.</p>
<h2>Draft Outline</h2>
<ul>
<li>Immutable invoice line items and tax snapshot storage.</li>
<li>Mid-cycle seat upgrades with deterministic proration math.</li>
<li>Grace periods, dunning retries, and webhook replay protection.</li>
</ul>
HTML,
                'category' => 'Product',
                'tags' => ['SaaS', 'Billing', 'PostgreSQL'],
                'cover_image' => null,
                'meta_title' => null,
                'meta_description' => null,
                'status' => PostStatus::Draft,
                'published_at' => null,
            ],
            [
                'author_id' => $authorId,
                'title' => 'Loftide Q4 Engineering & Delivery Retrospective',
                'slug' => 'loftide-q4-engineering-delivery-retrospective',
                'excerpt' => 'Key latency wins, client launches, and tooling upgrades shipped across our engineering squads this quarter.',
                'content' => <<<'HTML'
<p>Scheduled end-of-quarter roundup highlighting client production launches and internal stack upgrades at <strong>Loftide</strong>.</p>
<h2>Quarter Highlights</h2>
<ul>
<li><strong>KaryaPay Core API:</strong> sustained <code>120k+</code> daily transactions with zero settlement drift.</li>
<li><strong>MedLink Platform:</strong> cut patient booking drop-off by <strong>34%</strong> post-redesign.</li>
<li><strong>Starter Stack:</strong> standardized new engagements on Laravel 13, Tailwind CSS v4, and strict Pint/PHPUnit CI gates.</li>
</ul>
HTML,
                'category' => 'Company',
                'tags' => ['Loftide', 'Retrospective', 'Delivery'],
                'cover_image' => null,
                'meta_title' => 'Q4 Engineering Retrospective | Loftide',
                'meta_description' => 'Highlights from Loftide Q4 client deliveries, performance optimizations, and stack upgrades.',
                'status' => PostStatus::Scheduled,
                'published_at' => now()->addDays(4),
            ],
        ];

        foreach ($posts as $post) {
            $post['reading_time_minutes'] = Post::estimateReadingTime($post['content']);

            Post::query()->updateOrCreate(
                ['slug' => $post['slug']],
                $post,
            );
        }
    }
}
