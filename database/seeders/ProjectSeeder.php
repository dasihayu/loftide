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
                'title' => 'KaryaPay Merchant Portal and Core API',
                'slug' => 'karyapay-merchant-portal-core-api',
                'client_name' => 'PT KaryaPay Digital',
                'category' => 'FinTech',
                'summary' => 'Portal penyelesaian transaksi real-time, orkestrasi webhook, dan rekonsiliasi buku besar yang menangani lebih dari 120 ribu transaksi harian.',
                'description' => <<<'HTML'
<h2>Tantangan</h2>
<p>KaryaPay perlu mengganti sistem penyelesaian transaksi lama yang terpecah-pecah, kewalahan saat lonjakan pembayaran akhir bulan, dan tidak memiliki audit webhook yang andal.</p>
<h2>Solusi Rekayasa</h2>
<ul>
<li>Merancang <strong>jalur pemrosesan webhook idempoten</strong> dengan antrean Redis dan kunci advisory PostgreSQL.</li>
<li>Menerapkan buku besar penyelesaian transaksi berpasangan dengan pemeriksaan rekonsiliasi otomatis setiap 5 menit.</li>
<li>Membangun dashboard operasional pedagang dengan waktu respons di bawah satu detik dan laporan pembayaran yang dapat diunduh.</li>
</ul>
<blockquote><p>Hasil: SLA penyelesaian transaksi 99,98% untuk lebih dari 120.000 transaksi harian tanpa selisih rekonsiliasi.</p></blockquote>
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
                'summary' => 'Pemesanan pasien, jadwal tenaga medis, dan ruang kerja resep elektronik yang dirancang untuk jaringan multiklinik.',
                'description' => <<<'HTML'
<h2>Gambaran Umum</h2>
<p>Memodernisasi portal pemesanan lama MedLink menjadi ruang kerja telemedis multiklinik terpadu yang menghubungkan pasien, dokter, dan apotek mitra.</p>
<h2>Hasil Utama</h2>
<ul>
<li>Menyederhanakan alur pendaftaran yang mengutamakan mobile dan mengurangi pasien batal memesan sebesar <strong>34%</strong>.</li>
<li>Menyediakan jadwal tenaga medis real-time dengan pengaturan zona waktu dan pencegahan benturan jadwal otomatis.</li>
<li>Mengenkripsi catatan konsultasi dan menyediakan pelacakan pemenuhan resep elektronik.</li>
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
