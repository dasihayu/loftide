<?php

/*
|--------------------------------------------------------------------------
| Paket layanan & alur pesanan
|--------------------------------------------------------------------------
|
| Sementara: rentang anggaran masih nilai awal dan bisa berubah setelah
| pemilik menetapkan angka final. Harga per paket tidak disimpan di sini,
| tetapi di SiteSetting::package_prices supaya bisa diubah tanpa deploy.
|
*/

return [

    'budget_ranges' => [
        'belum-tahu' => 'Belum tahu',
        'di-bawah-2-juta' => '< Rp 2 juta',
        '2-5-juta' => 'Rp 2 - 5 juta',
        '5-15-juta' => 'Rp 5 - 15 juta',
        'di-atas-15-juta' => '> Rp 15 juta',
    ],

    'packages' => [
        'bantuan-tugas' => [
            'description' => 'Error, revisi, atau tugas yang bikin macet. Selesai hitungan jam sampai beberapa hari.',
            'basis' => 'Per tugas atau blok jam.',
            'timeline' => '1 sampai 3 hari kerja. Respons awal maksimal 1x24 jam kerja.',
            'cta' => 'Ajukan Bantuan',
            'includes' => [
                'Perbaikan error, bug, dan kode yang tidak jalan',
                'Setup, konfigurasi, dan deploy ke server',
                'Revisi halaman, form, atau tampilan yang sudah ada',
                'Review kode atau desain, lengkap dengan catatan perbaikan',
                'Bimbingan pengerjaan tugas: penjelasan langkah, alur, dan cara presentasinya',
            ],
            'excludes' => [
                'Fitur atau halaman baru dalam jumlah besar',
                'Biaya lisensi, domain, dan layanan pihak ketiga',
                'Pengerjaan yang diminta tanpa sesi penjelasan, untuk tugas bernilai akademik',
            ],
        ],
        'desain-brand' => [
            'description' => 'Identitas visual yang konsisten, dari logo sampai template media sosial.',
            'basis' => 'Per paket desain. Termasuk 2 putaran revisi.',
            'timeline' => '1 sampai 3 minggu.',
            'cta' => 'Mulai Desain',
            'includes' => [
                'Logo utama, logo sekunder, dan favicon',
                'Palet warna, tipografi, dan aturan penggunaan',
                'Brand guideline ringkas dalam satu dokumen',
                'Template media sosial dan dokumen kantor',
                'Semua aset final dalam format SVG, PNG, dan PDF',
            ],
            'excludes' => [
                'Pembuatan website atau aplikasi',
                'Foto produk dan video',
                'Biaya cetak dan produksi fisik',
            ],
        ],
        'aplikasi-profesional' => [
            'description' => 'Sistem yang dipakai tim Anda setiap hari, dibangun bertahap dan terukur.',
            'basis' => 'Per proyek. DP 50 persen saat kesepakatan.',
            'timeline' => '4 sampai 12 minggu, tergantung lingkup.',
            'cta' => 'Jadwalkan Discovery',
            'includes' => [
                'Sesi discovery: tujuan, alur kerja, dan batas lingkup',
                'Desain UI/UX dan prototipe sebelum coding',
                'Pengembangan aplikasi web, mobile, atau dashboard',
                'Integrasi database dan API',
                'Pengujian, deploy, dan pendampingan setelah rilis',
                'Serah terima kode dan dokumentasi',
                'Garansi perbaikan bug 30 hari setelah serah terima',
            ],
            'excludes' => [
                'Biaya server, domain, dan lisensi layanan pihak ketiga',
                'Fitur di luar lingkup kesepakatan (dihitung sebagai penawaran baru)',
                'Pemeliharaan jangka panjang (tersedia lewat paket Vendor)',
            ],
        ],
        'vendor' => [
            'description' => 'Tim desain dan engineering kami jadi bagian dari tim Anda, dengan kapasitas bulanan yang pasti.',
            'basis' => 'Bulanan, minimum 3 bulan.',
            'timeline' => 'Berkelanjutan.',
            'cta' => 'Minta Proposal Vendor',
            'includes' => [
                'Alokasi jam kerja per bulan yang disepakati',
                'Satu PIC tetap yang mengenal proyek Anda',
                'Siklus kerja dua minggu dengan demo berkala',
                'Laporan progres dan penggunaan jam setiap bulan',
                'SLA respons sesuai kesepakatan',
                'NDA dan invoice bulanan',
            ],
            'excludes' => [
                'Pekerjaan di luar alokasi jam (dihitung sebagai tambahan)',
                'Rekrutmen dan penggajian staf',
                'Dukungan 24/7, kecuali disepakati terpisah',
            ],
        ],
        'belum-yakin' => [
            'description' => 'Belum tahu paket mana yang cocok? Ceritakan kebutuhan Anda, kami bantu arahkan.',
            'basis' => 'Ditentukan setelah sesi awal.',
            'timeline' => 'Menyesuaikan lingkup.',
            'cta' => 'Ceritakan Kebutuhan',
            'includes' => [],
            'excludes' => [],
        ],
    ],

    'faqs' => [
        [
            'question' => 'Apakah harga bisa dinegosiasi?',
            'answer' => 'Bisa. Penawaran menyesuaikan lingkup dan tenggat, tapi cakupan kerja selalu ditulis di awal supaya tidak ada kejutan di tengah jalan.',
        ],
        [
            'question' => 'Apa yang terjadi kalau kebutuhan berubah saat pengerjaan?',
            'answer' => 'Permintaan di luar kesepakatan awal dihitung sebagai penawaran baru. Kami akan memberi tahu dampaknya ke biaya dan jadwal sebelum dikerjakan.',
        ],
        [
            'question' => 'Berapa lama revisi bisa dilakukan?',
            'answer' => 'Desain dan brand termasuk 2 putaran revisi. Aplikasi profesional mengikuti kesepakatan di dokumen penawaran.',
        ],
        [
            'question' => 'Apakah bisa mulai tanpa brief lengkap?',
            'answer' => 'Bisa. Isi form seadanya, lalu kami bantu merapikan lewat sesi discovery singkat.',
        ],
        [
            'question' => 'Bagaimana cara pembayarannya?',
            'answer' => 'Proyek memakai DP 50 persen, sisanya setelah serah terima. Paket Vendor ditagih bulanan. Bantuan cepat di bawah nominal tertentu dibayar penuh di awal.',
        ],
        [
            'question' => 'Apakah data dan ide saya aman?',
            'answer' => 'Kami menandatangani NDA untuk proyek yang membutuhkannya, dan tidak menampilkan pekerjaan klien di portofolio tanpa izin.',
        ],
    ],

    'seo' => [
        'title' => 'Paket Layanan | Loftide Software Studio',
        'description' => 'Empat paket Loftide: bantuan tugas dan IT, desain dan brand, aplikasi profesional, serta sewa vendor bulanan. Lingkup jelas, penawaran tertulis sebelum mulai.',
        'keywords' => 'jasa pembuatan aplikasi semarang, jasa desain brand, bantuan tugas IT, sewa vendor software house, jasa website perusahaan',
    ],

];
