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
                'description' => "Built an end-to-end merchant portal and fault-tolerant core settlement API for KaryaPay.\n\nWe redesigned the ingestion queue with idempotent webhook processing, double-entry ledger auditing, and sub-second settlement dashboards for finance operations teams.",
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
                'description' => "Modernized MedLink's legacy booking portal into a unified clinic operations platform.\n\nReduced patient intake drop-off by 34% and unified doctor availability, video consultations, and pharmacy fulfillment under a single modular architecture.",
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
                'description' => "Engineered a live dispatch console integrating GPS telemetry streams with warehouse manifest workflows.\n\nDispatchers can monitor SLA compliance, fuel efficiency, and route deviations in real time with automated client notifications.",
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
                'description' => "Designed and shipped a role-based procurement suite spanning 14 regional branches.\n\nIncludes configurable approval chains, automated 3-way invoice matching, and audit-ready export logs.",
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
                'description' => "Legacy case study for Sora Retail's multi-store POS sync backend.\n\nHandled intermittent store connectivity with deterministic event replay and automated daily accounting exports.",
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
            Project::query()->firstOrCreate(
                ['slug' => $project['slug']],
                $project,
            );
        }
    }
}
