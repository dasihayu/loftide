<?php

namespace App\Models;

use App\Enums\ServicePackage;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'site_name',
    'site_subtitle',
    'tagline',
    'services_line',
    'logo_path',
    'favicon_path',
    'og_image_path',
    'meta_title',
    'meta_description',
    'meta_keywords',
    'hero_headline',
    'hero_description',
    'hero_primary_cta_label',
    'hero_secondary_cta_label',
    'capabilities_heading',
    'capabilities_description',
    'capabilities',
    'package_prices',
    'contact_heading',
    'contact_description',
    'footer_description',
    'contact_email',
    'location',
    'location_detail',
    'whatsapp_number',
    'whatsapp_message',
    'whatsapp_enabled',
    'live_support_enabled',
    'contact_form_enabled',
    'instagram_url',
    'dribbble_url',
    'behance_url',
    'linkedin_url',
    'github_url',
    'x_url',
    'youtube_url',
    'tiktok_url',
])]
class SiteSetting extends Model
{
    public const CACHE_KEY = 'site_settings.current';

    private const DEFAULT_META_TITLE = 'Loftide - Software and Creative Studio';

    /**
     * Boot model events to keep the cached settings fresh.
     */
    protected static function booted(): void
    {
        static::saved(static function (): void {
            Cache::forget(self::CACHE_KEY);
        });

        static::deleted(static function (): void {
            Cache::forget(self::CACHE_KEY);
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'capabilities' => 'array',
            'package_prices' => 'array',
            'whatsapp_enabled' => 'boolean',
            'live_support_enabled' => 'boolean',
            'contact_form_enabled' => 'boolean',
        ];
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function metaTitle(): Attribute
    {
        return Attribute::get(static fn (?string $title): ?string => match ($title) {
            'Loftide — Software & Creative Studio',
            'Loftide  Software & Creative Studio',
            'Loftide | Software and Creative Studio' => self::DEFAULT_META_TITLE,
            default => $title,
        });
    }

    /**
     * Get the default site settings values.
     *
     * @return array<string, mixed>
     */
    public static function defaults(): array
    {
        return [
            'site_name' => 'Loftide',
            'site_subtitle' => 'Software and Creative Studio',
            'tagline' => 'Software and Creative Studio',
            'services_line' => 'Website • UI/UX • Aplikasi • Desain Visual',
            'logo_path' => null,
            'favicon_path' => null,
            'og_image_path' => null,
            'meta_title' => self::DEFAULT_META_TITLE,
            'meta_description' => 'Website cepat, UI/UX yang jelas, aplikasi siap pakai, dan identitas visual yang mudah dikenali. Diskusikan kebutuhan digital bisnis Anda bersama tim Loftide.',
            'meta_keywords' => 'studio software, creative studio, web development, desain ui ux, aplikasi mobile, desain visual',
            'hero_headline' => 'Mengubah ide menjadi pengalaman digital.',
            'hero_description' => 'Anda membawa tujuan bisnis, kami wujudkan menjadi website cepat, UI/UX yang nyaman dipakai, aplikasi stabil, dan identitas visual yang membuat brand Anda langsung dipercaya.',
            'hero_primary_cta_label' => 'Mulai Proyek',
            'hero_secondary_cta_label' => 'Lihat Studi Kasus',
            'capabilities_heading' => 'Dari ide mentah sampai produk siap dipakai pengguna.',
            'capabilities_description' => 'Satu tim desain dan engineering yang bekerja selaras, supaya Anda tidak perlu bolak-balik mengoordinasikan banyak vendor.',
            'capabilities' => self::defaultCapabilities(),
            'package_prices' => [],
            'contact_heading' => 'Ceritakan apa yang ingin Anda bangun.',
            'contact_description' => 'Tulis tujuan, target waktu, atau masalah yang ingin Anda bereskan. Pesan Anda langsung dibaca tim desain dan engineering, tanpa perantara.',
            'footer_description' => 'Mewujudkan website, aplikasi, dan identitas visual yang tenang dipakai dan siap tumbuh bersama bisnis Anda.',
            'contact_email' => (string) config('loftide.email', 'loftides@gmail.com'),
            'location' => (string) config('loftide.location', 'Semarang, Indonesia'),
            'location_detail' => 'Melayani klien di seluruh dunia · GMT+7 (WIB)',
            'whatsapp_number' => (string) config('loftide.whatsapp_number', '6285117116361'),
            'whatsapp_message' => 'Halo tim Loftide, saya ingin berdiskusi soal rencana proyek saya.',
            'whatsapp_enabled' => true,
            'live_support_enabled' => false,
            'contact_form_enabled' => false,
            'instagram_url' => config('loftide.socials.instagram'),
            'dribbble_url' => config('loftide.socials.dribbble'),
            'behance_url' => null,
            'linkedin_url' => config('loftide.socials.linkedin'),
            'github_url' => config('loftide.socials.github'),
            'x_url' => null,
            'youtube_url' => null,
            'tiktok_url' => null,
        ];
    }

    /**
     * Get the default four studio capabilities.
     *
     * @return list<array{num: string, title: string, description: string, tags: list<string>}>
     */
    public static function defaultCapabilities(): array
    {
        return [
            [
                'num' => '01',
                'title' => 'Website dan Web Platform',
                'description' => 'Website yang memuat cepat dan mengubah pengunjung jadi pelanggan, lengkap dengan CMS custom, platform SaaS, dan API yang tahan beban nyata.',
                'tags' => ['Laravel', 'Next.js', 'PostgreSQL', 'REST APIs'],
            ],
            [
                'num' => '02',
                'title' => 'UI/UX dan Design System',
                'description' => 'Alur produk yang langsung dipahami pengguna sejak klik pertama, diuji lewat prototipe interaktif sebelum satu baris kode pun ditulis.',
                'tags' => ['Figma', 'UX Research', 'Prototyping', 'Design Systems'],
            ],
            [
                'num' => '03',
                'title' => 'Aplikasi Web dan Mobile',
                'description' => 'Aplikasi iOS, Android, dan dashboard operasional yang nyaman dipakai tim Anda setiap hari, dirancang stabil dari rilis pertama sampai skala besar.',
                'tags' => ['Flutter', 'React Native', 'TypeScript', 'Realtime'],
            ],
            [
                'num' => '04',
                'title' => 'Desain Visual dan Brand Identity',
                'description' => 'Identitas visual, panduan brand, dan materi digital yang konsisten agar bisnis Anda langsung menonjol dan mudah diingat pelanggan.',
                'tags' => ['Brand Systems', 'Art Direction', 'Visual Identity'],
            ],
        ];
    }

    /**
     * Retrieve the active site settings instance with safe array caching.
     */
    public static function current(): self
    {
        if (! Schema::hasTable('site_settings')) {
            return new self(self::defaults());
        }

        $cached = Cache::get(self::CACHE_KEY);

        if (! is_array($cached)) {
            $record = self::query()->first();
            $cached = $record !== null ? $record->toArray() : self::defaults();
            Cache::forever(self::CACHE_KEY, $cached);
        }

        $instance = new self;
        $instance->forceFill($cached);
        $instance->exists = isset($cached['id']);

        return $instance;
    }

    /**
     * Retrieve or persist the editable settings record.
     */
    public static function currentOrCreate(): self
    {
        $record = self::query()->first();

        if ($record === null) {
            $record = self::query()->create(self::defaults());
        }

        return $record;
    }

    /**
     * Get the public URL for the studio logo.
     */
    public function logoUrl(): string
    {
        if ($this->logo_path) {
            return Storage::disk('public')->url($this->logo_path);
        }

        return asset('images/loftide-logo.png');
    }

    /**
     * Get the filesystem path for the studio logo (used for inline CID email embeds).
     */
    public function logoFilesystemPath(): string
    {
        if ($this->logo_path && Storage::disk('public')->exists($this->logo_path)) {
            return Storage::disk('public')->path($this->logo_path);
        }

        return public_path('images/loftide-logo.png');
    }

    /**
     * Get the public URL for the site favicon.
     */
    public function faviconUrl(): string
    {
        if ($this->favicon_path) {
            return Storage::disk('public')->url($this->favicon_path);
        }

        return asset('images/loftide-favicon.png');
    }

    /**
     * Get the MIME type hint for the favicon link tag.
     */
    public function faviconMimeType(): string
    {
        $path = strtolower((string) ($this->favicon_path ?: 'images/loftide-favicon.png'));

        return match (true) {
            str_ends_with($path, '.png') => 'image/png',
            str_ends_with($path, '.svg') => 'image/svg+xml',
            str_ends_with($path, '.ico') => 'image/x-icon',
            str_ends_with($path, '.webp') => 'image/webp',
            default => 'image/jpeg',
        };
    }

    /**
     * Get the public URL for the default OpenGraph image.
     */
    public function ogImageUrl(): string
    {
        if ($this->og_image_path) {
            return Storage::disk('public')->url($this->og_image_path);
        }

        return asset('images/og-default.png');
    }

    /**
     * Build the WhatsApp deep link when enabled and configured.
     */
    public function whatsappUrl(?string $customMessage = null): ?string
    {
        if (! $this->whatsapp_enabled) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', (string) $this->whatsapp_number);
        if (! $digits) {
            return null;
        }

        $resolvedMessage = trim((string) ($customMessage ?? ''));
        if ($resolvedMessage === '') {
            $resolvedMessage = (string) ($this->whatsapp_message ?: 'Halo tim Loftide, saya ingin berdiskusi tentang sebuah proyek.');
        }

        $text = rawurlencode($resolvedMessage);

        return "https://wa.me/{$digits}?text={$text}";
    }

    /**
     * Return all configured non-empty social media links keyed by platform.
     *
     * @return array<string, string>
     */
    public function socialLinks(): array
    {
        $links = [
            'instagram' => $this->instagram_url,
            'dribbble' => $this->dribbble_url,
            'behance' => $this->behance_url,
            'linkedin' => $this->linkedin_url,
            'github' => $this->github_url,
            'x' => $this->x_url,
            'youtube' => $this->youtube_url,
            'tiktok' => $this->tiktok_url,
        ];

        return array_filter(
            $links,
            static fn (?string $url): bool => $url !== null && trim($url) !== '',
        );
    }

    /**
     * Return the configured starting price for every service package.
     *
     * Keys always match ServicePackage values; an empty string means the
     * price is not set yet and the UI falls back to a scope-based note.
     *
     * @return array<string, string>
     */
    public function packagePrices(): array
    {
        $prices = is_array($this->package_prices) ? $this->package_prices : [];
        $resolved = [];

        foreach (ServicePackage::cases() as $package) {
            $resolved[$package->value] = trim((string) ($prices[$package->value] ?? ''));
        }

        return $resolved;
    }

    /**
     * Return the active list of studio capabilities.
     *
     * @return list<array{num: string, title: string, description: string, tags: list<string>}>
     */
    public function resolvedCapabilities(): array
    {
        if (! is_array($this->capabilities) || $this->capabilities === []) {
            return self::defaultCapabilities();
        }

        $items = [];
        foreach (array_values($this->capabilities) as $index => $item) {
            $title = trim((string) ($item['title'] ?? ''));
            if ($title === '') {
                continue;
            }

            $tags = is_array($item['tags'] ?? null)
                ? array_values(array_filter(array_map(static fn (mixed $tag): string => trim((string) $tag), $item['tags'])))
                : [];

            $items[] = [
                'num' => str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT),
                'title' => $title,
                'description' => trim((string) ($item['description'] ?? '')),
                'tags' => $tags,
            ];
        }

        return $items !== [] ? $items : self::defaultCapabilities();
    }
}
