<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $items = [
            [
                'question' => 'Bagaimana alur pemesanan di Loftide?',
                'answer' => 'Cukup isi form pesanan dengan tujuan, estimasi anggaran, dan target waktu Anda. Anda langsung menerima kode referensi dan halaman pantau status secara real-time. Lebih nyaman ngobrol cepat dulu? Hubungi tim kami langsung lewat WhatsApp.',
            ],
            [
                'question' => 'Apakah saya langsung ditagih setelah mengirim form pesanan?',
                'answer' => 'Sama sekali tidak. Mengirim form itu gratis dan tanpa komitmen. Kami berdiskusi dulu untuk merapikan lingkup kerja, lalu mengirim penawaran tertulis yang jelas sebelum Anda memutuskan mulai.',
            ],
            [
                'question' => 'Bagaimana kalau brief saya belum lengkap?',
                'answer' => 'Tidak masalah. Tulis saja apa yang ada di kepala Anda saat ini — tim kami akan membantu memecah prioritas, merapikan alur, dan menyusun lingkup kerja yang realistis lewat sesi diskusi singkat.',
            ],
            [
                'question' => 'Bagaimana skema pembayarannya?',
                'answer' => 'Untuk proyek aplikasi dan desain, Anda membayar DP 50% di awal dan 50% sisanya setelah serah terima selesai. Paket Vendor ditagih bulanan dengan kapasitas pasti, sementara bantuan cepat skala kecil dilunasi di awal agar pengerjaan langsung jalan.',
            ],
            [
                'question' => 'Apakah biaya bisa disesuaikan dengan anggaran saya?',
                'answer' => 'Bisa. Anda bisa menyesuaikan lingkup fitur dan prioritas agar pas dengan anggaran yang tersedia. Semua rincian kerja kami tulis transparan sejak awal supaya tidak ada biaya kejutan di tengah jalan.',
            ],
            [
                'question' => 'Berapa kali saya bisa meminta revisi?',
                'answer' => 'Paket Desain & Brand sudah mencakup 2 putaran revisi terarah. Untuk Aplikasi Profesional, jumlah revisi tertuang jelas di penawaran dan Anda langsung mendapat garansi perbaikan bug selama 30 hari setelah serah terima.',
            ],
            [
                'question' => 'Bagaimana jika kebutuhan saya berubah di tengah proyek?',
                'answer' => 'Perubahan di luar lingkup awal tetap bisa kami kerjakan sebagai penawaran tambahan yang terpisah. Anda selalu mendapat rincian dampak biaya dan jadwal terlebih dahulu — tidak ada yang dikerjakan tanpa persetujuan Anda.',
            ],
            [
                'question' => 'Apakah ide dan data bisnis saya terjamin kerahasiaannya?',
                'answer' => 'Ya. Kami siap menandatangani NDA sebelum melihat dokumen sensitif Anda, dan kami tidak pernah memajang karya klien di portofolio tanpa izin tertulis.',
            ],
        ];

        foreach ($items as $index => $item) {
            Faq::query()->firstOrCreate(
                ['question' => $item['question']],
                [
                    'answer' => $item['answer'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ],
            );
        }
    }
}
