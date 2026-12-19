<?php

namespace App\Support;

use App\Models\ShortPage;
use App\Models\ShortProduct;

class ShortPageDefaults
{
    /**
     * Exact 6 theme presets matching short-loftide/lib/themes/presets.ts.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function themePresets(): array
    {
        return [
            'storefront-emerald' => [
                'id' => 'storefront-emerald',
                'name' => 'Storefront Mint',
                'tagline' => 'Optimal untuk katalog dan produk digital',
                'mode' => 'light',
                'fontFamily' => 'jakarta',
                'layoutStyle' => 'storefront',
                'background' => [
                    'type' => 'gradient',
                    'value' => 'linear-gradient(180deg, #F3FBF7 0%, #FFFFFF 36%, #F4F7F5 100%)',
                    'outerValue' => 'linear-gradient(145deg, #0D3B2A 0%, #14533C 45%, #0A2E21 100%)',
                    'pattern' => 'none',
                    'patternColor' => 'rgba(15, 36, 27, 0.08)',
                ],
                'colors' => [
                    'text' => '#0F241B',
                    'mutedText' => '#4B6358',
                    'accent' => '#0E9F6E',
                    'accentText' => '#FFFFFF',
                    'cardBg' => '#FFFFFF',
                    'cardHoverBg' => '#F5FBF8',
                    'cardBorder' => 'rgba(14, 159, 110, 0.16)',
                    'cardText' => '#0F241B',
                    'cardMutedText' => '#567064',
                    'badgeBg' => '#E3F8EE',
                    'badgeText' => '#0A734F',
                    'headerBg' => 'rgba(15, 36, 27, 0.94)',
                    'headerText' => '#FFFFFF',
                    'avatarRing' => '#FFFFFF',
                ],
                'buttonStyle' => 'filled',
                'radius' => 'xl',
                'shadow' => 'soft',
            ],
            'minimal-light' => [
                'id' => 'minimal-light',
                'name' => 'Editorial Light',
                'tagline' => 'Bersih, modern, fokus pada konten',
                'mode' => 'light',
                'fontFamily' => 'jakarta',
                'layoutStyle' => 'floating',
                'background' => [
                    'type' => 'pattern',
                    'value' => '#F6F6F3',
                    'outerValue' => 'linear-gradient(160deg, #EFEFEA 0%, #F8F8F6 50%, #ECECE6 100%)',
                    'pattern' => 'dots',
                    'patternColor' => 'rgba(24, 24, 27, 0.08)',
                ],
                'colors' => [
                    'text' => '#141413',
                    'mutedText' => '#63635E',
                    'accent' => '#18181B',
                    'accentText' => '#FFFFFF',
                    'cardBg' => '#FFFFFF',
                    'cardHoverBg' => '#FAF9F5',
                    'cardBorder' => 'rgba(24, 24, 27, 0.10)',
                    'cardText' => '#141413',
                    'cardMutedText' => '#6B6B66',
                    'badgeBg' => '#F1F0EA',
                    'badgeText' => '#27272A',
                    'headerBg' => 'rgba(255, 255, 255, 0.85)',
                    'headerText' => '#141413',
                    'avatarRing' => '#FFFFFF',
                ],
                'buttonStyle' => 'filled',
                'radius' => 'xl',
                'shadow' => 'soft',
            ],
            'midnight-glass' => [
                'id' => 'midnight-glass',
                'name' => 'Midnight Glass',
                'tagline' => 'Gelap elegan dengan sentuhan kaca',
                'mode' => 'dark',
                'fontFamily' => 'space',
                'layoutStyle' => 'floating',
                'background' => [
                    'type' => 'mesh',
                    'value' => 'radial-gradient(circle at 15% 15%, rgba(99, 102, 241, 0.34), transparent 42%), radial-gradient(circle at 85% 22%, rgba(20, 184, 166, 0.24), transparent 44%), radial-gradient(circle at 50% 90%, rgba(168, 85, 247, 0.22), transparent 50%), #090A10',
                    'outerValue' => '#06070C',
                    'pattern' => 'grid',
                    'patternColor' => 'rgba(255, 255, 255, 0.04)',
                ],
                'colors' => [
                    'text' => '#F4F5F8',
                    'mutedText' => '#9CA3B8',
                    'accent' => '#6366F1',
                    'accentText' => '#FFFFFF',
                    'cardBg' => 'rgba(255, 255, 255, 0.065)',
                    'cardHoverBg' => 'rgba(255, 255, 255, 0.115)',
                    'cardBorder' => 'rgba(255, 255, 255, 0.13)',
                    'cardText' => '#F8FAFC',
                    'cardMutedText' => '#A1A9BE',
                    'badgeBg' => 'rgba(99, 102, 241, 0.22)',
                    'badgeText' => '#C7D2FE',
                    'headerBg' => 'rgba(15, 17, 26, 0.80)',
                    'headerText' => '#F4F5F8',
                    'avatarRing' => 'rgba(129, 140, 248, 0.65)',
                ],
                'buttonStyle' => 'glass',
                'radius' => 'xl',
                'shadow' => 'elevated',
            ],
            'warm-brutalist' => [
                'id' => 'warm-brutalist',
                'name' => 'Warm Brutalist',
                'tagline' => 'Tegas, playful, dengan shadow kontras',
                'mode' => 'light',
                'fontFamily' => 'space',
                'layoutStyle' => 'floating',
                'background' => [
                    'type' => 'solid',
                    'value' => '#FBF3E4',
                    'outerValue' => 'linear-gradient(135deg, #F5E6CC 0%, #FBF3E4 55%, #F2D7B6 100%)',
                    'pattern' => 'dots',
                    'patternColor' => 'rgba(28, 25, 23, 0.11)',
                ],
                'colors' => [
                    'text' => '#1C1917',
                    'mutedText' => '#57534E',
                    'accent' => '#D95D39',
                    'accentText' => '#FFFDF9',
                    'cardBg' => '#FFFDF9',
                    'cardHoverBg' => '#FFF7EB',
                    'cardBorder' => '#1C1917',
                    'cardText' => '#1C1917',
                    'cardMutedText' => '#57534E',
                    'badgeBg' => '#FDE047',
                    'badgeText' => '#1C1917',
                    'headerBg' => '#FFFDF9',
                    'headerText' => '#1C1917',
                    'avatarRing' => '#1C1917',
                ],
                'buttonStyle' => 'brutalist',
                'radius' => 'md',
                'shadow' => 'brutal',
            ],
            'editorial-serif' => [
                'id' => 'editorial-serif',
                'name' => 'Atelier Serif',
                'tagline' => 'Estetika majalah dan brand premium',
                'mode' => 'light',
                'fontFamily' => 'playfair',
                'layoutStyle' => 'floating',
                'background' => [
                    'type' => 'solid',
                    'value' => '#F4EFEA',
                    'outerValue' => 'linear-gradient(180deg, #EBE4DC 0%, #F4EFEA 100%)',
                    'pattern' => 'none',
                    'patternColor' => 'rgba(35, 31, 29, 0.08)',
                ],
                'colors' => [
                    'text' => '#231F1D',
                    'mutedText' => '#6E655F',
                    'accent' => '#7C2D12',
                    'accentText' => '#FDF8F5',
                    'cardBg' => 'rgba(255, 252, 249, 0.85)',
                    'cardHoverBg' => '#FFFFFF',
                    'cardBorder' => 'rgba(35, 31, 29, 0.18)',
                    'cardText' => '#231F1D',
                    'cardMutedText' => '#6E655F',
                    'badgeBg' => '#E9DFD5',
                    'badgeText' => '#5A2512',
                    'headerBg' => 'rgba(244, 239, 234, 0.90)',
                    'headerText' => '#231F1D',
                    'avatarRing' => '#DFD4C8',
                ],
                'buttonStyle' => 'outline',
                'radius' => 'full',
                'shadow' => 'none',
            ],
            'lime-pulse' => [
                'id' => 'lime-pulse',
                'name' => 'Lime Pulse',
                'tagline' => 'Enerjik ala kreator modern',
                'mode' => 'dark',
                'fontFamily' => 'jakarta',
                'layoutStyle' => 'floating',
                'background' => [
                    'type' => 'gradient',
                    'value' => 'linear-gradient(165deg, #163011 0%, #1F4417 50%, #11240D 100%)',
                    'outerValue' => '#0E1F0B',
                    'pattern' => 'none',
                    'patternColor' => 'rgba(210, 232, 35, 0.08)',
                ],
                'colors' => [
                    'text' => '#F7FEE7',
                    'mutedText' => '#C7DCBA',
                    'accent' => '#D2E823',
                    'accentText' => '#14240F',
                    'cardBg' => 'rgba(255, 255, 255, 0.09)',
                    'cardHoverBg' => 'rgba(210, 232, 35, 0.18)',
                    'cardBorder' => 'rgba(210, 232, 35, 0.30)',
                    'cardText' => '#F7FEE7',
                    'cardMutedText' => '#C7DCBA',
                    'badgeBg' => '#D2E823',
                    'badgeText' => '#14240F',
                    'headerBg' => 'rgba(18, 41, 14, 0.88)',
                    'headerText' => '#F7FEE7',
                    'avatarRing' => '#D2E823',
                ],
                'buttonStyle' => 'glass',
                'radius' => 'full',
                'shadow' => 'soft',
            ],
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public static function baseProfile(): array
    {
        return [
            'name' => 'Loftide',
            'handle' => '@loftide',
            'verified' => true,
            'location' => 'Indonesia',
            'roleTag' => 'Official Hub',
            'bio' => 'Semua tautan resmi, produk unggulan, penawaran spesial, dan kanal kontak Loftide dalam satu tempat.',
            'avatar' => '/images/short-demo/avatar-loftide.svg',
            'banner' => '/images/short-demo/banner-loftide-main.svg',
            'stats' => [
                ['label' => 'Pengguna', 'value' => '12K+'],
                ['label' => 'Produk', 'value' => '24'],
                ['label' => 'Rating', 'value' => '4.9'],
            ],
            'socials' => [
                ['platform' => 'website', 'label' => 'Website Loftide', 'url' => 'https://loftide.com'],
                ['platform' => 'instagram', 'label' => 'Instagram Loftide', 'url' => 'https://instagram.com'],
                ['platform' => 'tiktok', 'label' => 'TikTok Loftide', 'url' => 'https://tiktok.com'],
                ['platform' => 'youtube', 'label' => 'YouTube Loftide', 'url' => 'https://youtube.com'],
                ['platform' => 'whatsapp', 'label' => 'WhatsApp Loftide', 'url' => 'https://wa.me/6281234567890'],
            ],
            'whatsappFab' => [
                'enabled' => true,
                'label' => 'Chat Loftide',
                'url' => 'https://wa.me/6281234567890',
            ],
        ];
    }

    /**
     * Ensure Loftide has starter ShortProducts and ShortPages when opening the dashboard for the first time.
     */
    public static function ensureSeeded(): void
    {
        if (ShortProduct::query()->count() === 0) {
            foreach (self::defaultProducts() as $productData) {
                ShortProduct::query()->create($productData);
            }
        }

        if (ShortPage::query()->count() === 0) {
            $presets = self::themePresets();
            $baseProfile = self::baseProfile();

            ShortPage::query()->create([
                'slug' => 'home',
                'title' => 'Halaman Utama Loftide',
                'is_home' => true,
                'is_published' => true,
                'show_branding' => true,
                'profile' => $baseProfile,
                'theme' => $presets['storefront-emerald'],
                'blocks' => [
                    [
                        'id' => 'home-promo',
                        'type' => 'announcement',
                        'eyebrow' => 'PROMO RESMI LOFTIDE',
                        'title' => 'Diskon hingga 50% untuk Paket Produk Digital Loftide',
                        'description' => 'Berlaku minggu ini. Akses instan langsung aktif setelah pembayaran terkonfirmasi.',
                        'tag' => 'Terbatas',
                        'ctaLabel' => 'Buka Halaman Promo',
                        'url' => '/promo',
                    ],
                    [
                        'id' => 'home-featured',
                        'type' => 'featured_link',
                        'title' => 'Kunjungi Website Utama Loftide',
                        'subtitle' => 'Pelajari ekosistem, fitur lengkap, dan layanan terbaru dari Loftide',
                        'url' => 'https://loftide.com',
                        'image' => '/images/short-demo/featured-loftide.svg',
                        'badge' => 'Official Site',
                        'ctaLabel' => 'Buka Website',
                    ],
                    [
                        'id' => 'home-sec-links',
                        'type' => 'section_header',
                        'title' => 'Tautan Resmi Loftide',
                        'subtitle' => 'Akses cepat ke halaman dan campaign aktif kami',
                        'align' => 'left',
                    ],
                    [
                        'id' => 'home-l1',
                        'type' => 'link',
                        'title' => 'Promo dan Bundling Spesial Loftide',
                        'subtitle' => 'Halaman penawaran khusus dengan harga bundling hemat',
                        'url' => '/promo',
                        'icon' => 'sparkles',
                        'badge' => 'Promo',
                        'highlight' => true,
                    ],
                    [
                        'id' => 'home-l2',
                        'type' => 'link',
                        'title' => 'Katalog Produk Lengkap Loftide',
                        'subtitle' => 'Lihat seluruh produk digital, template dan layanan resmi',
                        'url' => '/produk',
                        'icon' => 'shopping-bag',
                        'badge' => '',
                        'highlight' => false,
                    ],
                    [
                        'id' => 'home-l3',
                        'type' => 'link',
                        'title' => 'Loftide New Release and Early Access',
                        'subtitle' => 'Daftar lebih awal untuk fitur dan produk terbaru Loftide',
                        'url' => '/launch',
                        'icon' => 'code',
                        'badge' => 'Baru',
                        'highlight' => false,
                    ],
                    [
                        'id' => 'home-sec-prod',
                        'type' => 'section_header',
                        'title' => 'Produk Unggulan Loftide',
                        'subtitle' => 'Klik produk untuk melihat detail, fitur dan cara pemesanan',
                        'align' => 'left',
                    ],
                    [
                        'id' => 'home-plist',
                        'type' => 'product_list',
                        'productSlugs' => ['loftide-pro-suite', 'loftide-starter-pack'],
                    ],
                    [
                        'id' => 'home-sec-grid',
                        'type' => 'section_header',
                        'title' => 'Pilihan Lainnya dari Loftide',
                        'subtitle' => '',
                        'align' => 'left',
                    ],
                    [
                        'id' => 'home-pgrid',
                        'type' => 'product_grid',
                        'productSlugs' => ['loftide-growth-tracker', 'loftide-digital-class', 'loftide-consultation', 'loftide-pro-suite'],
                    ],
                    [
                        'id' => 'home-div',
                        'type' => 'divider',
                        'label' => 'Update dan Bantuan',
                    ],
                    [
                        'id' => 'home-video',
                        'type' => 'video_embed',
                        'title' => 'Mengenal Ekosistem dan Produk Loftide dalam 3 Menit',
                        'caption' => 'Ringkasan cara kerja dan manfaat produk Loftide untuk kebutuhanmu',
                        'thumbnail' => '/images/short-demo/prod-class.svg',
                        'duration' => '03:15',
                        'url' => 'https://youtube.com',
                    ],
                    [
                        'id' => 'home-newsletter',
                        'type' => 'newsletter',
                        'title' => 'Dapatkan Info Promo dan Rilis Terbaru Loftide',
                        'description' => 'Masukkan email kamu untuk mendapatkan voucher khusus dan kabar rilis produk terbaru langsung dari tim Loftide.',
                        'placeholder' => 'nama@email.com',
                        'buttonLabel' => 'Daftar',
                        'successMessage' => 'Terima kasih! Email kamu sudah terdaftar di daftar update Loftide.',
                    ],
                    [
                        'id' => 'home-faq',
                        'type' => 'faq',
                        'title' => 'Pertanyaan Umum',
                        'items' => [
                            [
                                'question' => 'Bagaimana cara mendapatkan produk setelah melakukan pembayaran?',
                                'answer' => 'Akses produk digital Loftide akan langsung dikirim otomatis ke email dan WhatsApp yang kamu daftarkan setelah transaksi berhasil.',
                            ],
                            [
                                'question' => 'Apakah bisa konsultasi dulu sebelum membeli?',
                                'answer' => 'Tentu! Kamu bisa klik tombol Chat Loftide di pojok kanan bawah untuk berdiskusi langsung dengan tim kami melalui WhatsApp.',
                            ],
                        ],
                    ],
                ],
                'seo' => [
                    'title' => 'Loftide | Official Links and Products',
                    'description' => 'Halaman tautan resmi, katalog produk, dan promo terbaru dari Loftide.',
                ],
            ]);

            ShortPage::query()->create([
                'slug' => 'promo',
                'title' => 'Promo dan Bundling Spesial',
                'is_home' => false,
                'is_published' => true,
                'show_branding' => true,
                'profile' => array_merge($baseProfile, [
                    'name' => 'Loftide Promo',
                    'handle' => '@loftide / promo',
                    'roleTag' => 'Limited Offer',
                    'bio' => 'Penawaran spesial dan paket bundling resmi dari Loftide. Kuota harga promo terbatas selama periode campaign berlangsung.',
                    'banner' => '/images/short-demo/banner-loftide-promo.svg',
                    'stats' => [],
                ]),
                'theme' => $presets['warm-brutalist'],
                'blocks' => [
                    [
                        'id' => 'promo-ann',
                        'type' => 'announcement',
                        'eyebrow' => 'FLASH SALE LOFTIDE',
                        'title' => 'Hemat hingga Rp 220.000 di Semua Paket Produk Pilihan',
                        'description' => 'Harga coret berlaku otomatis saat checkout tanpa kode kupon.',
                        'tag' => 'Sisa 6 Slot',
                        'ctaLabel' => '',
                        'url' => '',
                    ],
                    [
                        'id' => 'promo-list',
                        'type' => 'product_list',
                        'productSlugs' => ['loftide-pro-suite', 'loftide-digital-class', 'loftide-growth-tracker'],
                    ],
                    [
                        'id' => 'promo-l1',
                        'type' => 'link',
                        'title' => 'Tanya Paket Custom / Pembelian Tim',
                        'subtitle' => 'Hubungi tim Loftide via WhatsApp untuk penawaran khusus',
                        'url' => 'https://wa.me/6281234567890',
                        'icon' => 'sparkles',
                        'badge' => 'Fast Response',
                        'highlight' => true,
                    ],
                ],
                'seo' => [
                    'title' => 'Promo dan Bundling Spesial | Loftide',
                    'description' => 'Penawaran terbatas dan harga bundling resmi produk-produk Loftide.',
                ],
            ]);

            ShortPage::query()->create([
                'slug' => 'launch',
                'title' => 'Loftide New Release',
                'is_home' => false,
                'is_published' => true,
                'show_branding' => true,
                'profile' => array_merge($baseProfile, [
                    'name' => 'Loftide Release',
                    'handle' => '@loftide / launch',
                    'roleTag' => 'Early Access',
                    'bio' => 'Peluncuran fitur dan produk terbaru dari Loftide. Dapatkan akses lebih awal beserta harga khusus periode rilis.',
                    'banner' => '/images/short-demo/banner-loftide-launch.svg',
                    'stats' => [],
                ]),
                'theme' => $presets['midnight-glass'],
                'blocks' => [
                    [
                        'id' => 'launch-video',
                        'type' => 'video_embed',
                        'title' => 'Sneak Peek: Rilis Terbaru Ekosistem Loftide',
                        'caption' => 'Lihat langsung pembaruan utama dan demo singkat produk terbaru kami',
                        'thumbnail' => '/images/short-demo/prod-class.svg',
                        'duration' => '04:20',
                        'url' => 'https://youtube.com',
                    ],
                    [
                        'id' => 'launch-l1',
                        'type' => 'link',
                        'title' => 'Klaim Akses Early Bird Loftide',
                        'subtitle' => 'Kuota terbatas untuk pendaftar periode peluncuran',
                        'url' => 'https://loftide.com',
                        'icon' => 'sparkles',
                        'badge' => 'Early Bird',
                        'highlight' => true,
                    ],
                    [
                        'id' => 'launch-prod',
                        'type' => 'product_list',
                        'productSlugs' => ['loftide-pro-suite'],
                    ],
                ],
                'seo' => [
                    'title' => 'Loftide New Release and Early Access',
                    'description' => 'Rilis terbaru dan akses awal produk dari ekosistem Loftide.',
                ],
            ]);
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function defaultProducts(): array
    {
        return [
            [
                'slug' => 'loftide-pro-suite',
                'title' => 'Loftide Workspace and Brand Kit Pro',
                'subtitle' => 'Paket lengkap template operasional, aset desain dan SOP digital Loftide',
                'category' => 'Digital Product',
                'price' => 199000,
                'original_price' => 399000,
                'is_free' => false,
                'thumbnail' => '/images/short-demo/prod-uikit.svg',
                'badge' => 'Best Seller',
                'stock_left' => 6,
                'sold_count' => 1240,
                'rating' => 4.9,
                'description' => 'Koleksi lengkap resource dan template resmi Loftide untuk mempercepat workflow bisnis, branding, dan peluncuran produk digital secara terstruktur.',
                'highlights' => [
                    'Akses instan langsung dari ekosistem Loftide',
                    'Termasuk dokumentasi penggunaan dan video panduan',
                    'Update berkala gratis tanpa biaya tambahan',
                ],
                'delivery_url' => 'https://loftide.com',
                'whatsapp_url' => 'https://wa.me/6281234567890',
                'is_active' => true,
            ],
            [
                'slug' => 'loftide-starter-pack',
                'title' => 'Loftide Starter Kit (Gratis)',
                'subtitle' => 'Checklist dan template dasar siap pakai dari tim Loftide',
                'category' => 'Template',
                'price' => 0,
                'original_price' => null,
                'is_free' => true,
                'thumbnail' => '/images/short-demo/prod-notion.svg',
                'badge' => 'Gratis',
                'stock_left' => null,
                'sold_count' => 3420,
                'rating' => 5.0,
                'description' => 'Mulai rapiin alur kerja dan perencanaan produk kamu dengan starter kit resmi dari Loftide. 100% gratis tanpa syarat.',
                'highlights' => [
                    'Siap duplikasi dalam 1 klik',
                    'Format fleksibel untuk tim kecil maupun personal',
                    'Langsung aktif setelah akses',
                ],
                'delivery_url' => 'https://loftide.com',
                'whatsapp_url' => 'https://wa.me/6281234567890',
                'is_active' => true,
            ],
            [
                'slug' => 'loftide-growth-tracker',
                'title' => 'Loftide Business and Cashflow Tracker',
                'subtitle' => 'Rekap penjualan, margin dan target bulanan otomatis',
                'category' => 'Template',
                'price' => 119000,
                'original_price' => 219000,
                'is_free' => false,
                'thumbnail' => '/images/short-demo/prod-excel.svg',
                'badge' => 'Hemat 45%',
                'stock_left' => null,
                'sold_count' => 780,
                'rating' => 4.9,
                'description' => 'Dashboard pencatatan performa penjualan, arus kas, dan laporan bulanan otomatis dalam format Rupiah (IDR) yang mudah dipantau setiap hari.',
                'highlights' => [
                    'Grafik tren 12 bulan otomatis',
                    'Kompatibel dengan Google Sheets dan Microsoft Excel',
                    'Bonus panduan baca laporan keuangan praktis',
                ],
                'delivery_url' => 'https://loftide.com',
                'whatsapp_url' => 'https://wa.me/6281234567890',
                'is_active' => true,
            ],
            [
                'slug' => 'loftide-digital-class',
                'title' => 'Loftide Masterclass: Scale Digital Product',
                'subtitle' => '20+ materi video terstruktur langsung dari tim Loftide',
                'category' => 'Course',
                'price' => 279000,
                'original_price' => 499000,
                'is_free' => false,
                'thumbnail' => '/images/short-demo/prod-class.svg',
                'badge' => '20+ Video',
                'stock_left' => null,
                'sold_count' => 530,
                'rating' => 4.9,
                'description' => 'Pelajari strategi riset, pembuatan produk, hingga optimalisasi halaman penjualan agar konversi terus bertumbuh secara konsisten.',
                'highlights' => [
                    'Akses video HD selamanya',
                    'Studi kasus nyata dan worksheet siap pakai',
                    'Grup diskusi komunitas Loftide',
                ],
                'delivery_url' => 'https://loftide.com',
                'whatsapp_url' => 'https://wa.me/6281234567890',
                'is_active' => true,
            ],
            [
                'slug' => 'loftide-consultation',
                'title' => 'Sesi Konsultasi 1-on-1 bersama Tim Loftide',
                'subtitle' => 'Bedah kebutuhan produk, sistem dan strategi digital (60 Menit)',
                'category' => '1:1 Session',
                'price' => 350000,
                'original_price' => 500000,
                'is_free' => false,
                'thumbnail' => '/images/short-demo/featured-loftide.svg',
                'badge' => 'Limited',
                'stock_left' => 3,
                'sold_count' => 112,
                'rating' => 5.0,
                'description' => 'Diskusi langsung 60 menit bersama tim Loftide untuk memetakan solusi terbaik, review halaman atau produk, beserta dokumen rekomendasi tertulis.',
                'highlights' => [
                    'Sesi privat 60 menit via Google Meet',
                    'Rangkuman action plan setelah sesi selesai',
                    'Prioritas support via WhatsApp selama 7 hari',
                ],
                'delivery_url' => 'https://loftide.com',
                'whatsapp_url' => 'https://wa.me/6281234567890',
                'is_active' => true,
            ],
        ];
    }
}
