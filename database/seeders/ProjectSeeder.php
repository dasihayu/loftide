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
                'summary' => '120.000+ transaksi harian tuntas tanpa selisih saldo. Sistem settlement real-time dan portal merchant yang tetap tenang di puncak gajian akhir bulan.',
                'description' => <<<'HTML'
<h2>Masalah yang Menghambat Pertumbuhan</h2>
<p>Setiap puncak pembayaran akhir bulan, sistem settlement lama KaryaPay kewalahan. Webhook yang datang dua kali memicu catatan ganda, sementara tim finance harus menyisir ribuan baris transaksi secara manual.</p>
<p>Merchant ikut frustrasi karena status pencairan dana tidak bisa dipantau secara langsung. Antrean tiket komplain pun menumpuk di hari yang seharusnya menjadi momen terbaik bisnis mereka.</p>
<h2>Yang Kami Bangun Bersama Tim KaryaPay</h2>
<ul>
<li><strong>Pemrosesan webhook idempoten:</strong> Antrean Redis dan kunci advisory PostgreSQL memastikan satu transaksi hanya tercatat sekali, bahkan saat gateway mengirim ulang callback berkali-kali.</li>
<li><strong>Buku besar berpasangan &amp; cek otomatis tiap 5 menit:</strong> Anomali saldo langsung terdeteksi sebelum merchant menyadarinya, sehingga tim finance tidak perlu lembur rekonsiliasi manual.</li>
<li><strong>Portal merchant dengan respons di bawah satu detik:</strong> Merchant memantau status settlement dan mengunduh laporan pencairan kapan saja, tanpa harus menghubungi tim CS Anda.</li>
</ul>
<blockquote><p>Hasil nyata: SLA settlement 99,98% untuk lebih dari 120.000 transaksi harian, dengan nol selisih rekonsiliasi sejak hari pertama rilis.</p></blockquote>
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
                'summary' => 'Pasien batal booking turun 34%. Alur konsultasi mobile-first yang menyatukan jadwal dokter, catatan medis terenkripsi, dan resep elektronik di satu tempat.',
                'description' => <<<'HTML'
<h2>Tantangan di Lapangan</h2>
<p>Pasien yang sedang sakit tidak punya tenaga untuk mengisi form panjang di layar ponsel. Portal lama MedLink membuat banyak calon pasien menyerah di tengah proses pendaftaran.</p>
<p>Di sisi klinik, jadwal dokter lintas cabang kerap bentrok dan apotek mitra masih mengonfirmasi resep lewat pesan manual yang rawan terlewat.</p>
<h2>Perubahan yang Langsung Terasa</h2>
<ul>
<li><strong>Alur booking ringkas dari ponsel:</strong> Pasien memilih dokter dan jadwal hanya dalam beberapa ketukan, menekan angka batal booking hingga <strong>34%</strong>.</li>
<li><strong>Jadwal dokter real-time lintas zona waktu:</strong> Sistem mencegah jadwal ganda secara otomatis, sehingga admin klinik tidak lagi sibuk menggeser antrean pasien.</li>
<li><strong>Rekam konsultasi terenkripsi &amp; pelacakan resep:</strong> Dokter menulis resep langsung ke apotek mitra, dan pasien tahu persis kapan obat siap diambil.</li>
</ul>
<blockquote><p>Hasil nyata: Pendaftaran pasien lebih lancar dari ponsel, koordinasi dokter-apotek rapi, dan klinik melayani lebih banyak konsultasi tanpa menambah admin.</p></blockquote>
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
                'summary' => 'Pantau 450+ armada pengiriman dalam satu layar real-time. Deteksi rute melenceng lebih cepat, kirim ETA otomatis ke klien, dan rapikan bukti serah terima tanpa kejar-kejaran di WhatsApp.',
                'description' => <<<'HTML'
<h2>Masalah Sebelumnya</h2>
<p>Mengelola lebih dari <strong>450 armada pengiriman</strong> tanpa visibilitas langsung menguras waktu tim operasional. Begitu truk terlambat, staf harus menelepon sopir satu per satu sambil menjawab pesan klien yang menanyakan posisi muatan.</p>
<p>Bukti serah terima pun sering terlambat terkumpul, menghambat penagihan ke pelanggan korporat.</p>
<h2>Cara Kerja Sistem Baru</h2>
<ul>
<li><strong>Peta armada live dengan peringatan dini:</strong> Aliran GPS berbasis WebSocket langsung memberi tahu operator saat kendaraan berhenti terlalu lama atau melenceng dari rute.</li>
<li><strong>Notifikasi ETA otomatis berbasis geofence:</strong> Klien menerima kabar waktu tiba secara otomatis saat armada mendekati lokasi, memangkas pertanyaan rutin ke tim operasional.</li>
<li><strong>Laporan SLA per koridor, regu sopir, dan hub:</strong> Manajer logistik langsung melihat jalur mana yang paling sering macet dan mengambil keputusan berdasarkan data nyata.</li>
</ul>
<blockquote><p>Hasil nyata: 450+ armada terpantau dari satu ruang kendali, transparansi pengiriman meningkat, dan evaluasi SLA selesai dalam hitungan klik.</p></blockquote>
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
                'summary' => 'Pengadaan di 14 cabang tanpa kejar-kejaran spreadsheet. Pengajuan barang, tender vendor, dan persetujuan anggaran selesai dalam satu alur yang mudah diaudit.',
                'description' => <<<'HTML'
<h2>Kenapa Spreadsheet Tidak Lagi Cukup</h2>
<p>Di <strong>14 cabang operasional</strong>, pengajuan pembelian sebelumnya berjalan lewat file Excel yang berpindah-pindah lewat email. Persetujuan anggaran sering macet berhari-hari, dan kesalahan pencocokan invoice vendor baru ketahuan saat tutup buku.</p>
<h2>Solusi yang Kami Rancang</h2>
<ul>
<li><strong>Persetujuan berjenjang sesuai pusat biaya:</strong> Setiap pengajuan otomatis masuk ke atasan yang tepat sesuai plafon departemen, tanpa menebak siapa yang harus menandatangani.</li>
<li><strong>Pencocokan otomatis 3 arah (PO, tanda terima, dan faktur):</strong> Sistem menahan pembayaran lebih atau barang kurang sebelum dana keluar ke vendor.</li>
<li><strong>Jejak audit permanen &amp; ekspor akuntansi sekali klik:</strong> Tim keuangan menutup pembukuan lebih cepat dengan riwayat persetujuan yang siap diaudit kapan saja.</li>
</ul>
<blockquote><p>Hasil nyata: 14 cabang bekerja di satu sumber data yang sama, memangkas proses persetujuan manual dan menutup celah kebocoran anggaran.</p></blockquote>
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
                'summary' => 'Kasir tetap melayani pembeli meski internet toko putus. Begitu koneksi kembali, transaksi dan stok di semua cabang langsung sinkron otomatis tanpa data bentrok.',
                'description' => <<<'HTML'
<h2>Tantangan di Toko Cabang</h2>
<p>Saat jam belanja memuncak dan internet toko mendadak putus, kasir yang bergantung penuh pada cloud langsung terhenti. Antrean mengular, pembeli batal transaksi, dan angka stok pusat sering tidak cocok saat tutup toko.</p>
<h2>Arsitektur Tahan Gangguan</h2>
<ul>
<li><strong>Transaksi tetap jalan tanpa internet:</strong> Mesin sinkronisasi offline-first mencatat setiap penjualan di perangkat toko lalu memutar ulang antrean secara deterministik begitu koneksi pulih.</li>
<li><strong>Resolusi bentrok stok otomatis:</strong> Pembaruan barang dari banyak cabang diproses berurutan dengan aman, sehingga tidak ada lagi stok minus yang membingungkan gudang.</li>
<li><strong>Rekonsiliasi tutup hari otomatis:</strong> Pemilik bisnis langsung melihat omzet dan sisa stok akurat dari seluruh outlet setiap malam tanpa menunggu laporan manual cabang.</li>
</ul>
<blockquote><p>Hasil nyata: Toko cabang tidak pernah berhenti melayani pembeli karena gangguan sinyal, sementara stok pusat selalu sinkron setiap tutup hari.</p></blockquote>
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
