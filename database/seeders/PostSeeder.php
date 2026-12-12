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
                'title' => 'Membangun Payment Pipeline Tanpa Downtime',
                'slug' => 'designing-zero-downtime-payment-pipelines',
                'excerpt' => 'Cara kami menyusun consumer webhook yang idempotent, lock ledger, dan deployment yang mulus untuk klien FinTech bervolume tinggi.',
                'content' => <<<'HTML'
<p>Sistem pembayaran bervolume tinggi gagal tanpa terasa ketika <strong>idempotency key</strong> dan isolation level database dianggap urusan belakangan.</p>
<h2>Prinsip Reliabilitas Utama</h2>
<p>Di beban kerja FinTech produksi, Loftide menyusun penulisan settlement di atas tiga jaminan yang tidak bisa ditawar:</p>
<ul>
<li><strong>Idempotency key deterministik</strong> yang diverifikasi sebelum saldo diubah.</li>
<li><strong>Tabel transactional outbox</strong> supaya webhook hilir tidak pernah berbeda dari commit ledger.</li>
<li><strong>Migrasi expand-and-contract</strong> yang memungkinkan rilis di tengah hari tanpa mengunci tabel yang sibuk.</li>
</ul>
<blockquote><p>Kalau sebuah consumer webhook tidak bisa memutar ulang payload yang sama sepuluh kali dengan aman, sistem itu belum siap menangani uang produksi.</p></blockquote>
<h3>Pola Ledger Idempotent</h3>
<pre><code>DB::transaction(function () use ($payload): void {
    $event = WebhookEvent::firstOrCreate(['external_id' => $payload['id']]);
    if ($event->wasRecentlyCreated) {
        LedgerEntry::recordSettlement($payload);
    }
});</code></pre>
<p>Gabungkan dengan reconciliation otomatis tiap lima menit dan alert dead-letter queue untuk menangkap anomali sebelum merchant menyadarinya.</p>
HTML,
                'category' => 'Arsitektur',
                'tags' => ['Laravel', 'PostgreSQL', 'FinTech', 'Reliability'],
                'cover_image' => null,
                'meta_title' => 'Payment Pipeline Tanpa Downtime di Laravel | Loftide',
                'meta_description' => 'Pola praktis untuk webhook idempotent, double-entry ledger, dan migrasi tanpa downtime di sistem FinTech produksi.',
                'status' => PostStatus::Published,
                'published_at' => now()->subDays(2),
            ],
            [
                'author_id' => $authorId,
                'title' => 'Queue Laravel yang Scalable di Produksi',
                'slug' => 'scalable-laravel-queues-in-production',
                'excerpt' => 'Memisahkan supervisor Horizon, mengisolasi webhook pihak ketiga yang lambat, dan menjaga email transaksional tetap di bawah satu detik.',
                'content' => <<<'HTML'
<p>Menaruh semua background job di satu queue <code>default</code> adalah cara tercepat mengubah export CSV yang lambat menjadi email reset password yang tertunda.</p>
<h2>Topologi Queue Dasar</h2>
<p>Di berbagai deployment klien, kami memisahkan beban kerja berdasarkan toleransi latensi dan profil kegagalannya:</p>
<ol>
<li><code>mail-critical</code> — OTP, alert login, dan receipt transaksional (&lt; 2 detik SLA).</li>
<li><code>webhooks</code> — callback pembayaran dan logistik eksternal dengan exponential backoff.</li>
<li><code>reports</code> — export PDF/CSV berat yang diisolasi ke worker prioritas rendah.</li>
</ol>
<blockquote><p>Selalu pisahkan panggilan HTTP pihak ketiga dari job domain internal supaya gangguan di upstream tidak membuat aplikasi inti kelaparan.</p></blockquote>
<p>Setel <code>$tries</code>, <code>$backoff</code>, dan <code>maxExceptions</code> secara eksplisit di setiap job class, jangan bergantung pada default worker global.</p>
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
                'title' => 'Kenapa Kami Mulai dari Monolith Modular',
                'slug' => 'why-we-default-to-monolithic-modular-architectures-first',
                'excerpt' => 'Menghindari beban microservices yang terlalu dini sambil menjaga batas domain tetap rapi untuk tim produk yang terus tumbuh.',
                'content' => <<<'HTML'
<p>Tim engineering tahap awal dan mid-market jarang terhambat oleh batas throughput satu node. Yang mereka rasakan justru <strong>coordination overhead</strong>.</p>
<h2>Menjaga Batas Tanpa Loncatan Jaringan</h2>
<p>Di dalam monolith Laravel yang modular, kami memisahkan setiap domain bisnis dengan:</p>
<ul>
<li>Service class khusus dan DTO bertipe untuk komunikasi antar modul.</li>
<li>Kepemilikan tabel database yang jelas, tanpa join lintas domain secara ad-hoc.</li>
<li>Architecture test otomatis yang memeriksa batas namespace di setiap pull request.</li>
</ul>
<p>Tim bisa merilis dua kali lebih cepat, sambil tetap bebas memecah jalur yang panas menjadi service terpisah hanya ketika telemetry benar-benar menuntutnya.</p>
HTML,
                'category' => 'Arsitektur',
                'tags' => ['Architecture', 'Domain Design', 'Engineering'],
                'cover_image' => null,
                'meta_title' => 'Monolith Modular untuk Tim Produk | Loftide',
                'meta_description' => 'Cara Loftide menyusun monolith modular agar pengiriman tetap cepat tanpa mengorbankan kemudahan perawatan jangka panjang.',
                'status' => PostStatus::Published,
                'published_at' => now()->subDays(14),
            ],
            [
                'author_id' => $authorId,
                'title' => 'Catatan Arsitektur Billing Multi-Tenant',
                'slug' => 'multi-tenant-billing-architecture-notes',
                'excerpt' => 'Draf awal soal metering berbasis seat, rollup pemakaian, dan kasus proration untuk platform B2B SaaS.',
                'content' => <<<'HTML'
<p>Catatan engineering untuk membahas primitif billing B2B SaaS berulang sebelum review final.</p>
<h2>Kerangka Draf</h2>
<ul>
<li>Invoice line item yang immutable dan penyimpanan snapshot pajak.</li>
<li>Upgrade seat di tengah siklus dengan perhitungan proration yang deterministik.</li>
<li>Grace period, retry dunning, dan proteksi replay webhook.</li>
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
                'title' => 'Retrospektif Engineering & Delivery Loftide Q4',
                'slug' => 'loftide-q4-engineering-delivery-retrospective',
                'excerpt' => 'Perbaikan latensi, peluncuran klien, dan upgrade tooling yang dikerjakan tim engineering kami sepanjang kuartal ini.',
                'content' => <<<'HTML'
<p>Rangkuman akhir kuartal yang dijadwalkan, menyoroti peluncuran produksi klien dan upgrade stack internal di <strong>Loftide</strong>.</p>
<h2>Sorotan Kuartal</h2>
<ul>
<li><strong>KaryaPay Core API:</strong> stabil di <code>120k+</code> transaksi harian tanpa selisih settlement.</li>
<li><strong>MedLink Platform:</strong> menurunkan drop-off booking pasien sebesar <strong>34%</strong> setelah redesign.</li>
<li><strong>Starter Stack:</strong> menstandarkan proyek baru di Laravel 13, Tailwind CSS v4, dan gate CI Pint/PHPUnit yang ketat.</li>
</ul>
HTML,
                'category' => 'Perusahaan',
                'tags' => ['Loftide', 'Retrospective', 'Delivery'],
                'cover_image' => null,
                'meta_title' => 'Retrospektif Engineering Q4 | Loftide',
                'meta_description' => 'Sorotan pengiriman klien, optimasi performa, dan upgrade stack Loftide di Q4.',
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
