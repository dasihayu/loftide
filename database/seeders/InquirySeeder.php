<?php

namespace Database\Seeders;

use App\Enums\InquiryStatus;
use App\Models\Inquiry;
use App\Models\User;
use Illuminate\Database\Seeder;

class InquirySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $replierId = User::query()->value('id');

        $inquiries = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@kargoplus.example.com',
                'company' => 'KargoPlus Logistics',
                'subject' => 'Estimasi integrasi API ekspedisi & ketersediaan tim backend',
                'message' => "Halo tim Loftide,\n\nDi Q1 ini kami berencana menghubungkan WMS gudang kami dengan API tiga ekspedisi regional supaya cetak resi dan pelacakan paket berjalan otomatis. Apakah tim Anda tersedia untuk squad 2 backend engineer, dan berapa perkiraan durasi sprint-nya?\n\nTerima kasih,\nBudi",
                'status' => InquiryStatus::Unread,
                'replied_by' => null,
                'reply_subject' => null,
                'reply_body' => null,
                'read_at' => null,
                'replied_at' => null,
                'created_at' => now()->subHours(2),
            ],
            [
                'name' => 'Nadia Kusuma',
                'email' => 'nadia@velorahealth.example.com',
                'company' => 'Velora Health',
                'subject' => 'Ruang lingkup & paket Vendor Q1 pasca-rilis MedLink',
                'message' => "Halo Loftide,\n\nSetelah peluncuran MedLink berjalan mulus, kami ingin melanjutkan kerja sama dalam skema retainer 3 bulan. Fokus utama kami di Q1 adalah jadwal mobile untuk dokter dan ekspor laporan analitik klinik.\n\nApakah tim Anda senggang Kamis ini untuk sesi diskusi 30 menit?",
                'status' => InquiryStatus::Unread,
                'replied_by' => null,
                'reply_subject' => null,
                'reply_body' => null,
                'read_at' => null,
                'replied_at' => null,
                'created_at' => now()->subHours(6),
            ],
            [
                'name' => 'Raka Pratama',
                'email' => 'raka@nusantarafintech.example.com',
                'company' => 'PT Nusantara FinTech',
                'subject' => 'Estimasi pembangunan ulang ERP pengadaan & aplikasi mobile merchant',
                'message' => "Selamat siang tim Loftide,\n\nKami sedang mencari partner engineering untuk membangun ulang ERP pengadaan internal sekaligus merilis aplikasi mobile bagi merchant kami. Target rilis ada di pertengahan 2027.\n\nDokumen apa saja yang Anda butuhkan agar kami bisa mendapat estimasi awal dan tahapan pengerjaan?",
                'status' => InquiryStatus::Unread,
                'replied_by' => null,
                'reply_subject' => null,
                'reply_body' => null,
                'read_at' => null,
                'replied_at' => null,
                'created_at' => now()->subHours(18),
            ],
            [
                'name' => 'Dimas Wijaya',
                'email' => 'dimas@soraretail.example.com',
                'company' => 'Sora Retail Systems',
                'subject' => 'Audit performa API sinkronisasi POS multi-cabang',
                'message' => "Halo tim,\n\nAPI sinkronisasi kasir kami mulai mengalami lock PostgreSQL cukup tinggi setiap jam sibuk akhir pekan. Kami baru membaca artikel Loftide soal payment pipeline tanpa downtime dan ingin menjadwalkan audit arsitektur selama 2 minggu.",
                'status' => InquiryStatus::Replied,
                'replied_by' => $replierId,
                'reply_subject' => 'Re: Audit performa API sinkronisasi POS multi-cabang',
                'reply_body' => '<p>Halo Dimas,</p><p>Terima kasih sudah menghubungi kami — lock PostgreSQL di jam puncak akhir pekan memang bikin deg-degan, apalagi saat antrean kasir sedang ramai.</p><p>Kami siap memulai <strong>audit performa PostgreSQL &amp; antrean selama 2 minggu</strong> mulai Senin depan. Di akhir pekan kedua, Anda akan langsung memegang:</p><ul><li><strong>Peta bottleneck query &amp; lock</strong> — tahu persis tabel dan query mana yang menahan kasir Anda.</li><li><strong>Rekomendasi pemisahan worker pool</strong> — agar sinkronisasi stok tidak saling sikut dengan transaksi checkout.</li><li><strong>Roadmap perbaikan siap eksekusi</strong> — diurutkan dari dampak terbesar dan paling cepat diturunkan ke produksi.</li></ul><p>Jam berapa Anda senggang besok untuk kickoff teknis selama 30 menit?</p>',
                'read_at' => now()->subDays(2),
                'replied_at' => now()->subDays(2)->addHours(3),
                'created_at' => now()->subDays(2)->subHours(1),
            ],
            [
                'name' => 'Siti Rahma',
                'email' => 'siti@arsipmedia.example.com',
                'company' => 'Arsip Media',
                'subject' => 'Pembaruan landing page company profile untuk pameran pekan depan',
                'message' => "Halo tim Loftide,\n\nKami butuh pembaruan cepat untuk landing page company profile menjelang pameran dagang minggu depan. Apakah Loftide menerima pengerjaan kilat 3 hari kerja?",
                'status' => InquiryStatus::Archived,
                'replied_by' => null,
                'reply_subject' => null,
                'reply_body' => null,
                'read_at' => now()->subDays(9),
                'replied_at' => null,
                'created_at' => now()->subDays(10),
            ],
        ];

        foreach ($inquiries as $inquiry) {
            Inquiry::query()->updateOrCreate(
                [
                    'email' => $inquiry['email'],
                    'subject' => $inquiry['subject'],
                ],
                $inquiry,
            );
        }
    }
}
