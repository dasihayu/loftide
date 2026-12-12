<?php

namespace Database\Seeders;

use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $projects = [
            [
                'title' => 'KaryaPay Merchant Portal & Core API',
                'slug' => 'karyapay-merchant-portal-core-api',
                'client_name' => 'PT KaryaPay Digital',
                'category' => 'FinTech',
                'summary' => 'Real-time settlement portal, webhook orchestration, and ledger reconciliation engine handling 120k+ daily merchant transactions.',
                'description' => <<<'HTML'
<h2>Challenge</h2>
<p>KaryaPay needed to replace a fragmented legacy settlement system that struggled during end-of-month merchant payout spikes and lacked reliable webhook auditing.</p>
<h2>Engineering Solution</h2>
<ul>
<li>Designed an <strong>idempotent webhook ingestion pipeline</strong> backed by Redis queues and PostgreSQL advisory locks.</li>
<li>Implemented a double-entry settlement ledger with automated reconciliation checks every 5 minutes.</li>
<li>Built a sub-second merchant operations dashboard with exportable payout statements.</li>
</ul>
<blockquote><p>Result: 99.98% settlement SLA across 120,000+ daily transactions with zero reconciliation drift.</p></blockquote>
HTML,
                'tech_stack' => ['Laravel', 'PostgreSQL', 'Redis', 'Tailwind CSS'],
                'live_url' => 'https://karyapay.example.com',
                'repository_url' => null,
                'status' => ProjectStatus::Published,
                'is_featured' => true,
                'sort_order' => 1,
                'published_at' => now()->subDays(18),
            ],
            [
                'title' => 'MedLink Telehealth Platform Redesign',
                'slug' => 'medlink-telehealth-platform-redesign',
                'client_name' => 'Velora Health',
                'category' => 'HealthTech',
                'summary' => 'HIPAA-aligned patient booking, clinician scheduling, and e-prescription workspace built for multi-clinic networks.',
                'description' => <<<'HTML'
<h2>Overview</h2>
<p>Modernized MedLink's legacy booking portal into a unified multi-clinic telehealth workspace connecting patients, physicians, and partner pharmacies.</p>
<h2>Key Deliverables</h2>
<ul>
<li>Streamlined mobile-first intake flow that cut patient booking drop-off by <strong>34%</strong>.</li>
<li>Real-time clinician schedule matrix with automatic timezone and slot conflict guards.</li>
<li>Encrypted consultation notes and structured e-prescription fulfillment tracking.</li>
</ul>
HTML,
                'tech_stack' => ['Laravel', 'Livewire', 'MySQL', 'WebRTC'],
                'live_url' => 'https://medlink.example.com',
                'repository_url' => null,
                'status' => ProjectStatus::Published,
                'is_featured' => true,
                'sort_order' => 2,
                'published_at' => now()->subDays(31),
            ],
            [
                'title' => 'ArgoFleet Real-Time Logistics Dashboard',
                'slug' => 'argofleet-real-time-logistics-dashboard',
                'client_name' => 'KargoPlus Logistics',
                'category' => 'Logistics',
                'summary' => 'Fleet telemetry, route anomaly alerting, and automated proof-of-delivery dispatch for 450+ regional delivery vehicles.',
                'description' => <<<'HTML'
<h2>Scope</h2>
<p>Engineered a live dispatch console integrating GPS vehicle telemetry streams with warehouse manifest and proof-of-delivery workflows across <strong>450+ fleet units</strong>.</p>
<h3>Highlights</h3>
<ul>
<li>WebSocket telemetry map with automatic idle-time and route deviation alerts.</li>
<li>Automated client ETA notifications triggered on geofence arrival events.</li>
<li>SLA compliance reporting segmented by corridor, driver squad, and hub.</li>
</ul>
HTML,
                'tech_stack' => ['Laravel', 'TypeScript', 'PostgreSQL', 'WebSockets'],
                'live_url' => 'https://argofleet.example.com',
                'repository_url' => null,
                'status' => ProjectStatus::Published,
                'is_featured' => true,
                'sort_order' => 3,
                'published_at' => now()->subDays(12),
            ],
            [
                'title' => 'Nusantara ERP Procurement Suite',
                'slug' => 'nusantara-erp-procurement-suite',
                'client_name' => 'Nusantara Industrial Group',
                'category' => 'Enterprise Web',
                'summary' => 'Multi-branch purchase requisition, vendor bidding, and budget approval system replacing manual spreadsheet workflows.',
                'description' => <<<'HTML'
<h2>System Architecture</h2>
<p>Designed and shipped a role-based procurement suite spanning <strong>14 regional branches</strong>, replacing disconnected spreadsheet approvals.</p>
<ul>
<li>Configurable multi-tier approval chains tied to departmental cost centers.</li>
<li>Automated 3-way matching between purchase orders, goods receipts, and vendor invoices.</li>
<li>Immutable audit trail with one-click accounting exports.</li>
</ul>
HTML,
                'tech_stack' => ['Laravel', 'PostgreSQL', 'Tailwind CSS', 'Docker'],
                'live_url' => null,
                'repository_url' => null,
                'status' => ProjectStatus::Draft,
                'is_featured' => false,
                'sort_order' => 4,
                'published_at' => null,
            ],
            [
                'title' => 'SoraPOS Offline-First Retail Sync',
                'slug' => 'sorapos-offline-first-retail-sync',
                'client_name' => 'Sora Retail Systems',
                'category' => 'SaaS',
                'summary' => 'Multi-outlet point of sale synchronization engine with conflict resolution and real-time inventory ledger.',
                'description' => <<<'HTML'
<h2>Case Study Summary</h2>
<p>Built an offline-tolerant POS synchronization backend for multi-outlet retail stores operating under intermittent connectivity.</p>
<ul>
<li>Deterministic event replay queue resolving concurrent stock updates safely.</li>
<li>Automated end-of-day branch reconciliation and central inventory rollups.</li>
</ul>
HTML,
                'tech_stack' => ['Laravel', 'SQLite', 'Redis', 'Flutter'],
                'live_url' => 'https://sorapos.example.com',
                'repository_url' => null,
                'status' => ProjectStatus::Archived,
                'is_featured' => false,
                'sort_order' => 5,
                'published_at' => now()->subMonths(5),
            ],
        ];

        foreach ($projects as $project) {
            Project::query()->updateOrCreate(
                ['slug' => $project['slug']],
                $project,
            );
        }
    }
}
