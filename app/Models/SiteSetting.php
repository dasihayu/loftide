<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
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
    'contact_heading',
    'contact_description',
    'footer_description',
    'contact_email',
    'location',
    'location_detail',
    'whatsapp_number',
    'whatsapp_message',
    'whatsapp_enabled',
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
            'whatsapp_enabled' => 'boolean',
        ];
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
            'site_subtitle' => 'Software & Creative',
            'tagline' => (string) config('loftide.tagline', 'Software & Creative Studio'),
            'services_line' => (string) config('loftide.services', 'Websites • UI/UX • Apps • Visual Design'),
            'logo_path' => null,
            'favicon_path' => null,
            'og_image_path' => null,
            'meta_title' => 'Loftide — Software & Creative Studio',
            'meta_description' => 'Loftide is a Software & Creative Studio specializing in Websites, UI/UX, Apps, and Visual Design. Turning ideas into digital experiences.',
            'meta_keywords' => 'software studio, creative studio, web development, ui ux design, mobile apps, visual design',
            'hero_headline' => (string) config('loftide.motto', 'Turning ideas into digital experiences.'),
            'hero_description' => 'Loftide blends product engineering and creative craft — building resilient websites, intuitive UI/UX, scalable apps, and cohesive visual design made to ride every tide of growth.',
            'hero_primary_cta_label' => 'Start a Project',
            'hero_secondary_cta_label' => 'Explore Selected Work',
            'capabilities_heading' => 'Engineering rigor meets creative craft.',
            'capabilities_description' => 'One multidisciplinary studio from concept and visual identity through UI/UX design and production code — zero lost-in-translation handoffs.',
            'capabilities' => self::defaultCapabilities(),
            'contact_heading' => 'Tell us what you are building next.',
            'contact_description' => 'Share your goals, rough timeline, or creative vision. Your note goes straight to our design & engineering leads — never a generic sales queue.',
            'footer_description' => 'Turning ideas into digital experiences.',
            'contact_email' => (string) config('loftide.email', 'hello@loftide.com'),
            'location' => (string) config('loftide.location', 'Bandung, Indonesia'),
            'location_detail' => (string) config('loftide.location_detail', 'Serving clients worldwide · GMT+7 (WIB)'),
            'whatsapp_number' => (string) config('loftide.whatsapp_number', '6281234567890'),
            'whatsapp_message' => (string) config('loftide.whatsapp_message', 'Hi Loftide team, I would like to discuss a project.'),
            'whatsapp_enabled' => true,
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
                'title' => 'Websites & Web Platforms',
                'description' => 'Fast marketing websites, custom CMS builds, multi-tenant SaaS platforms, and fault-tolerant APIs engineered for real-world scale.',
                'tags' => ['Laravel', 'Next.js', 'PostgreSQL', 'REST APIs'],
            ],
            [
                'num' => '02',
                'title' => 'UI/UX & Design Systems',
                'description' => 'Product discovery, user journeys, interactive prototypes, and tokenized design systems crafted for clarity, speed, and conversion.',
                'tags' => ['Figma', 'UX Research', 'Prototyping', 'Design Systems'],
            ],
            [
                'num' => '03',
                'title' => 'Web & Mobile Apps',
                'description' => 'End-to-end application engineering for iOS, Android, operational dashboards, and internal portals built for daily reliability.',
                'tags' => ['Flutter', 'React Native', 'TypeScript', 'Realtime'],
            ],
            [
                'num' => '04',
                'title' => 'Visual Design & Brand Identity',
                'description' => 'Cohesive visual direction, brand guidelines, digital collateral, and product art direction that make your digital presence unmistakable.',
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

        return asset('images/loftide.jpeg');
    }

    /**
     * Get the filesystem path for the studio logo (used for inline CID email embeds).
     */
    public function logoFilesystemPath(): string
    {
        if ($this->logo_path && Storage::disk('public')->exists($this->logo_path)) {
            return Storage::disk('public')->path($this->logo_path);
        }

        return public_path('images/loftide.jpeg');
    }

    /**
     * Get the public URL for the site favicon.
     */
    public function faviconUrl(): string
    {
        if ($this->favicon_path) {
            return Storage::disk('public')->url($this->favicon_path);
        }

        return $this->logoUrl();
    }

    /**
     * Get the MIME type hint for the favicon link tag.
     */
    public function faviconMimeType(): string
    {
        $path = strtolower((string) ($this->favicon_path ?: $this->logo_path ?: 'images/loftide.jpeg'));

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

        return $this->logoUrl();
    }

    /**
     * Build the WhatsApp deep link when enabled and configured.
     */
    public function whatsappUrl(): ?string
    {
        if (! $this->whatsapp_enabled) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', (string) $this->whatsapp_number);
        if (! $digits) {
            return null;
        }

        $text = rawurlencode((string) ($this->whatsapp_message ?: 'Hi, I would like to discuss a project.'));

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
