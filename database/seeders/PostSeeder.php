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
                'title' => 'Cara Membangun Payment Pipeline Tanpa Downtime (dan Tanpa Saldo Ganda)',
                'slug' => 'designing-zero-downtime-payment-pipelines',
                'excerpt' => 'Satu webhook yang terkirim dua kali bisa mengacaukan saldo ribuan merchant. Ini 3 pola praktis untuk menjaga transaksi tetap aman saat rilis di jam sibuk.',
                'content' => <<<'HTML'
<p>Bayangkan pukul 10 pagi di tanggal gajian. Traffic sedang puncak-puncaknya, gateway mengirim ulang webhook yang sama dua kali, dan tiba-tiba saldo merchant tercatat ganda.</p>
<p>Masalah seperti ini jarang muncul di staging. Ia baru meledak di produksi ketika <strong>idempotency key</strong> dan isolation level database dianggap urusan belakangan.</p>
<h2>3 Jaminan Wajib Sebelum Menyentuh Uang Produksi</h2>
<p>Agar Anda bisa merilis pembaruan di tengah hari tanpa menahan napas, bangun jalur settlement Anda di atas tiga aturan ini:</p>
<ul>
<li><strong>Idempotency key yang konsisten:</strong> Periksa ID eksternal sebelum mengubah saldo, sehingga callback berulang tidak pernah memicu pencatatan ganda.</li>
<li><strong>Tabel transactional outbox:</strong> Simpan event dalam transaksi database yang sama dengan ledger, supaya notifikasi ke layanan lain selalu cocok dengan saldo asli.</li>
<li><strong>Migrasi expand-and-contract:</strong> Tambah kolom baru dulu, migrasi data bertahap, baru hapus kolom lama — rilis jalan terus tanpa mengunci tabel transaksi Anda.</li>
</ul>
<blockquote><p>Uji sederhananya begini: kalau consumer webhook Anda tidak aman saat menerima payload yang sama 10 kali berturut-turut, sistem itu belum siap menangani uang sungguhan.</p></blockquote>
<h3>Pola Ledger Idempoten di Laravel</h3>
<pre><code>DB::transaction(function () use ($payload): void {
    $event = WebhookEvent::firstOrCreate(['external_id' => $payload['id']]);
    if ($event->wasRecentlyCreated) {
        LedgerEntry::recordSettlement($payload);
    }
});</code></pre>
<p>Tambahkan cek rekonsiliasi otomatis setiap 5 menit dan alert dead-letter queue. Dengan begitu, tim Anda menangkap selisih dalam hitungan menit — jauh sebelum merchant sempat mengirim tiket komplain.</p>
HTML,
                'category' => 'Arsitektur',
                'tags' => ['Laravel', 'PostgreSQL', 'FinTech', 'Reliability'],
                'cover_image' => null,
                'meta_title' => 'Payment Pipeline Tanpa Downtime di Laravel | Loftide',
                'meta_description' => 'Cegah saldo ganda dan downtime saat rilis. Pelajari 3 pola idempotency webhook, transactional outbox, dan migrasi aman untuk sistem pembayaran Laravel.',
                'status' => PostStatus::Published,
                'published_at' => now()->subDays(2),
            ],
            [
                'author_id' => $authorId,
                'title' => 'Jangan Taruh Semua Job di Satu Queue: Jaga OTP Terkirim di Bawah 2 Detik',
                'slug' => 'scalable-laravel-queues-in-production',
                'excerpt' => 'Export CSV yang lambat tidak seharusnya membuat pengguna menunggu email reset password selama 15 menit. Begini cara memisahkan jalur Horizon di produksi.',
                'content' => <<<'HTML'
<p>Menaruh semua background job ke satu queue <code>default</code> terasa praktis di minggu pertama. Sampai suatu pagi seorang admin mengunduh laporan 50.000 baris, dan puluhan pengguna gagal login karena kode OTP mereka ikut mengantre di belakang.</p>
<p>Kabar baiknya, Anda tidak perlu menambah server mahal untuk membereskan ini. Anda hanya perlu memisahkan jalur kerja berdasarkan seberapa cepat pengguna menunggunya.</p>
<h2>Topologi 3 Jalur yang Teruji di Produksi</h2>
<p>Pisahkan supervisor Laravel Horizon Anda menjadi tiga jalur terpisah agar gangguan di satu tempat tidak merembet ke fitur inti:</p>
<ol>
<li><code>mail-critical</code> — OTP, alert keamanan, dan bukti bayar. Pengguna sedang menatap layar menunggu ini, jadi jaga SLA di bawah 2 detik.</li>
<li><code>webhooks</code> — Callback pembayaran dan ekspedisi pihak ketiga, lengkap dengan jeda ulang bertahap saat server mitra sedang lambat.</li>
<li><code>reports</code> — Export PDF dan CSV berukuran besar di worker prioritas rendah, agar tidak pernah menyandera transaksi pengguna lain.</li>
</ol>
<blockquote><p>Aturan emasnya: pisahkan panggilan HTTP ke layanan luar dari job inti aplikasi Anda. Saat API pihak ketiga melambat, produk Anda tetap responsif.</p></blockquote>
<p>Terakhir, tulis <code>$tries</code>, <code>$backoff</code>, dan <code>maxExceptions</code> secara eksplisit di setiap kelas job. Jangan biarkan satu konfigurasi global menentukan nasib semua proses penting bisnis Anda.</p>
HTML,
                'category' => 'Engineering',
                'tags' => ['Laravel', 'Redis', 'Queues', 'DevOps'],
                'cover_image' => null,
                'meta_title' => 'Topologi Queue Laravel & Horizon untuk Produksi | Loftide',
                'meta_description' => 'Cara memisahkan queue Laravel Horizon agar export berat dan webhook lambat tidak menunda OTP atau email transaksional pengguna Anda.',
                'status' => PostStatus::Published,
                'published_at' => now()->subDays(6),
            ],
            [
                'author_id' => $authorId,
                'title' => 'Kenapa Tim Produk Anda Sebaiknya Mulai dari Monolith Modular, Bukan Microservices',
                'slug' => 'why-we-default-to-monolithic-modular-architectures-first',
                'excerpt' => 'Sebagian besar tim berkembang tidak terhambat oleh batas server — melainkan waktu yang habis untuk mengurus belasan repo. Ini cara merilis 2x lebih cepat dengan batas domain tetap rapi.',
                'content' => <<<'HTML'
<p>Banyak tim teknologi memecah aplikasi menjadi microservices terlalu cepat, padahal pengguna aktif mereka masih bisa dilayani satu server dengan santai.</p>
<p>Akibatnya langsung terasa: satu perubahan fitur kecil butuh 4 pull request, koordinasi deploy yang melelahkan, dan debugging lintas jaringan yang menghabiskan akhir pekan.</p>
<h2>Rapi Seperti Microservices, Cepat Seperti Monolith</h2>
<p>Di dalam satu codebase Laravel yang modular, Anda tetap bisa menjaga batas antar domain bisnis tanpa repot mengurus loncatan jaringan:</p>
<ul>
<li><strong>Kontrak jelas antar modul:</strong> Modul saling bicara lewat service class dan DTO bertipe, bukan saling mengintip isi internal masing-masing.</li>
<li><strong>Kepemilikan tabel yang tegas:</strong> Setiap domain memegang tabelnya sendiri, tanpa query join lintas modul secara sembarangan.</li>
<li><strong>Penjaga otomatis di CI:</strong> Architecture test langsung menolak pull request yang melanggar batas namespace sebelum kode sempat masuk branch utama.</li>
</ul>
<blockquote><p>Tujuan arsitektur bukan terlihat canggih di papan tulis, melainkan membuat tim Anda tetap cepat merilis fitur di tahun kedua dan ketiga.</p></blockquote>
<p>Dengan pondasi ini, tim Anda bisa merilis dua kali lebih cepat hari ini — dan tetap mudah memecah bagian tertentu jadi service terpisah nanti, tepat ketika data trafik benar-benar membutuhkannya.</p>
HTML,
                'category' => 'Arsitektur',
                'tags' => ['Architecture', 'Domain Design', 'Engineering'],
                'cover_image' => null,
                'meta_title' => 'Monolith Modular untuk Tim Produk yang Ingin Rilis Cepat | Loftide',
                'meta_description' => 'Hindari jebakan microservices terlalu dini. Pelajari cara membangun monolith modular di Laravel agar rilis lebih cepat dan kode tetap mudah dirawat.',
                'status' => PostStatus::Published,
                'published_at' => now()->subDays(14),
            ],
            [
                'author_id' => $authorId,
                'title' => 'Cetak Biru Billing Multi-Tenant: Cegah Drama Proration di SaaS B2B Anda',
                'slug' => 'multi-tenant-billing-architecture-notes',
                'excerpt' => 'Upgrade kursi di tengah bulan, pajak yang berubah, dan pembayaran gagal adalah sumber tiket support paling mahal di SaaS. Ini catatan arsitektur untuk membereskannya sejak awal.',
                'content' => <<<'HTML'
<p>Di produk B2B SaaS, satu kesalahan hitung invoice jauh lebih menyakitkan daripada bug tampilan. Klien kehilangan kepercayaan, dan tim Anda terpaksa mengoreksi tagihan satu per satu secara manual.</p>
<p>Draf ini merangkum pola inti yang kami siapkan agar sistem tagihan multi-tenant Anda tetap akurat saat klien menambah atau mengurangi kursi kapan saja.</p>
<h2>3 Poin Utama yang Sedang Kami Susun</h2>
<ul>
<li><strong>Baris invoice yang tidak bisa diubah:</strong> Simpan snapshot harga dan tarif pajak saat tagihan terbit, sehingga perubahan paket di masa depan tidak merusak laporan keuangan lama.</li>
<li><strong>Hitung proration yang pasti:</strong> Saat klien menambah pengguna di hari ke-17, sistem menghitung selisih tagihan secara konsisten sampai rupiah terakhir.</li>
<li><strong>Masa tenggang &amp; penagihan ulang otomatis:</strong> Beri pengingat ramah saat kartu gagal terdebit, tanpa langsung memutus akses kerja tim klien secara mendadak.</li>
</ul>
HTML,
                'category' => 'Product',
                'tags' => ['SaaS', 'Billing', 'PostgreSQL'],
                'cover_image' => null,
                'meta_title' => 'Arsitektur Billing Multi-Tenant untuk SaaS B2B | Loftide',
                'meta_description' => 'Catatan teknis merancang billing multi-tenant, perhitungan proration kursi, dan invoice immutable untuk platform B2B SaaS.',
                'status' => PostStatus::Draft,
                'published_at' => null,
            ],
            [
                'author_id' => $authorId,
                'title' => 'Laporan Lapangan Q4: 120 Ribu Transaksi Harian, Drop-Off Turun 34%, dan Upgrade Stack Kami',
                'slug' => 'loftide-q4-engineering-delivery-retrospective',
                'excerpt' => 'Bukan sekadar daftar rilis — ini angka nyata yang dicapai klien kami sepanjang Q4 dan standar baru yang kini Anda dapatkan di setiap proyek Loftide.',
                'content' => <<<'HTML'
<p>Setiap akhir kuartal, kami meninjau satu hal penting: seberapa besar dampak nyata yang dirasakan pengguna dari kode yang kami kirim ke produksi.</p>
<p>Berikut rangkuman pencapaian klien dan peningkatan standar kerja di <strong>Loftide</strong> sepanjang kuartal ini.</p>
<h2>Dampak Nyata di Produksi Klien</h2>
<ul>
<li><strong>KaryaPay Core API:</strong> Menangani <code>120.000+</code> transaksi setiap hari dengan SLA 99,98% dan nol selisih settlement di puncak gajian.</li>
<li><strong>MedLink Telehealth:</strong> Redesign alur booking mobile berhasil memangkas pasien yang batal mendaftar sebesar <strong>34%</strong>.</li>
<li><strong>Standar Starter Stack Baru:</strong> Setiap proyek baru kini langsung berjalan di Laravel 13, Tailwind CSS v4, serta pagar otomatis Pint dan PHPUnit — artinya rilis lebih cepat dengan risiko regresi jauh lebih rendah.</li>
</ul>
<blockquote><p>Standar yang lebih rapi di dapur kami berarti waktu rilis yang lebih singkat dan aplikasi yang lebih tenang untuk bisnis Anda.</p></blockquote>
HTML,
                'category' => 'Perusahaan',
                'tags' => ['Loftide', 'Retrospective', 'Delivery'],
                'cover_image' => null,
                'meta_title' => 'Laporan Lapangan & Retrospektif Q4 | Loftide',
                'meta_description' => 'Hasil nyata proyek klien Loftide di Q4: 120 ribu transaksi harian tanpa selisih, drop-off turun 34%, dan standar starter stack terbaru.',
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
