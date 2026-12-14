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
                'answer' => 'Isi form pesanan untuk menyampaikan tujuan, perkiraan anggaran, dan target waktu. Setelah terkirim, Anda langsung mendapat kode referensi dan halaman pantau status. Jika masih ingin tanya cepat dulu sebelum mengisi form, Anda bisa langsung menghubungi kami lewat WhatsApp.',
            ],
            [
                'question' => 'Apakah saya langsung dikenakan biaya saat mengirim pesanan?',
                'answer' => 'Tidak. Mengirim form pesanan tidak langsung menimbulkan tagihan. Kami akan berdiskusi dulu untuk merapikan lingkup, lalu mengirimkan penawaran tertulis sebelum pekerjaan dimulai.',
            ],
            [
                'question' => 'Apakah bisa mulai tanpa brief lengkap?',
                'answer' => 'Bisa. Isi form seadanya sesuai yang Anda tahu, lalu kami bantu merapikan lingkup dan prioritas lewat sesi diskusi singkat.',
            ],
            [
                'question' => 'Bagaimana cara pembayarannya?',
                'answer' => 'Proyek memakai DP 50 persen di awal, sisanya setelah serah terima. Paket Vendor ditagih bulanan. Bantuan cepat di bawah nominal tertentu dibayar penuh di awal.',
            ],
            [
                'question' => 'Apakah harga bisa dinegosiasi?',
                'answer' => 'Bisa. Penawaran menyesuaikan lingkup dan tenggat, tetapi cakupan kerja selalu ditulis jelas di awal supaya tidak ada kejutan di tengah jalan.',
            ],
            [
                'question' => 'Berapa lama revisi bisa dilakukan?',
                'answer' => 'Desain dan brand termasuk 2 putaran revisi. Aplikasi profesional mengikuti kesepakatan revisi dan masa garansi bug 30 hari di dokumen penawaran.',
            ],
            [
                'question' => 'Apa yang terjadi kalau kebutuhan berubah saat pengerjaan?',
                'answer' => 'Permintaan di luar kesepakatan awal dihitung sebagai penawaran tambahan. Kami selalu memberi tahu dampaknya ke biaya dan jadwal sebelum dikerjakan.',
            ],
            [
                'question' => 'Apakah data dan ide saya aman?',
                'answer' => 'Ya. Kami siap menandatangani NDA untuk proyek yang membutuhkannya, dan tidak menampilkan pekerjaan klien di portofolio tanpa izin.',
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
