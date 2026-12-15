<?php

namespace App\Support;

use App\Models\Post;
use App\Models\Project;
use App\Models\SiteSetting;
use Illuminate\Support\Str;

class SeoSchema
{
    /**
     * Build the primary Organization / ProfessionalService schema from live SiteSetting.
     *
     * @return array<string, mixed>
     */
    public static function organization(SiteSetting $settings): array
    {
        $homeUrl = route('home');
        $sameAs = array_values($settings->socialLinks());

        $locationParts = array_values(array_filter(array_map('trim', explode(',', (string) $settings->location))));
        $address = null;
        if ($locationParts !== []) {
            $address = array_filter([
                '@type' => 'PostalAddress',
                'addressLocality' => $locationParts[0] ?? null,
                'addressCountry' => $locationParts[1] ?? 'ID',
            ], static fn (mixed $value): bool => $value !== null && $value !== '');
        }

        $contactPoint = array_filter([
            '@type' => 'ContactPoint',
            'contactType' => 'customer service',
            'email' => $settings->contact_email ?: null,
            'url' => $settings->whatsappUrl(),
            'availableLanguage' => ['Indonesian', 'English'],
        ], static fn (mixed $value): bool => $value !== null && $value !== '');

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'ProfessionalService',
            '@id' => $homeUrl.'#organization',
            'name' => $settings->site_name,
            'url' => $homeUrl,
            'logo' => $settings->logoUrl(),
            'image' => $settings->ogImageUrl(),
            'description' => $settings->meta_description ?: $settings->hero_description,
            'email' => $settings->contact_email ?: null,
            'address' => $address,
            'areaServed' => 'Indonesia',
            'contactPoint' => count($contactPoint) > 2 ? [$contactPoint] : null,
            'sameAs' => $sameAs !== [] ? $sameAs : null,
        ], static fn (mixed $value): bool => $value !== null && $value !== '' && $value !== []);
    }

    /**
     * Build the WebSite schema referencing the studio Organization.
     *
     * @return array<string, mixed>
     */
    public static function website(SiteSetting $settings): array
    {
        $homeUrl = route('home');

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $homeUrl.'#website',
            'name' => $settings->site_name,
            'url' => $homeUrl,
            'description' => $settings->meta_description ?: $settings->hero_description,
            'inLanguage' => 'id-ID',
            'publisher' => [
                '@id' => $homeUrl.'#organization',
            ],
        ], static fn (mixed $value): bool => $value !== null && $value !== '');
    }

    /**
     * Build a dynamic FAQPage schema from active FAQ items.
     *
     * @param  list<array{question: string, answer: string}>  $faqs
     * @return array<string, mixed>|null
     */
    public static function faqPage(array $faqs): ?array
    {
        $entities = [];

        foreach ($faqs as $faq) {
            $question = trim((string) ($faq['question'] ?? ''));
            $answer = trim((string) ($faq['answer'] ?? ''));

            if ($question === '' || $answer === '') {
                continue;
            }

            $entities[] = [
                '@type' => 'Question',
                'name' => $question,
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text' => $answer,
                ],
            ];
        }

        if ($entities === []) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => $entities,
        ];
    }

    /**
     * Build a Service schema for an individual service package page.
     *
     * @param  array{value: string, label: string, description: string, basis?: string, timeline?: string, includes?: list<string>}  $package
     * @return array<string, mixed>
     */
    public static function service(array $package, SiteSetting $settings, string $url): array
    {
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Service',
            'name' => $package['label'],
            'serviceType' => $package['label'],
            'description' => $package['description'],
            'url' => $url,
            'areaServed' => 'Indonesia',
            'provider' => [
                '@type' => 'Organization',
                '@id' => route('home').'#organization',
                'name' => $settings->site_name,
                'url' => route('home'),
            ],
        ], static fn (mixed $value): bool => $value !== null && $value !== '');
    }

    /**
     * Build an ItemList schema of service packages for the services index page.
     *
     * @param  list<array{value: string, label: string, description: string}>  $packages
     * @return array<string, mixed>|null
     */
    public static function servicesList(array $packages, SiteSetting $settings): ?array
    {
        if ($packages === []) {
            return null;
        }

        $items = [];
        foreach (array_values($packages) as $index => $package) {
            $url = route('public.services.show', ['package' => $package['value']]);
            $items[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'item' => [
                    '@type' => 'Service',
                    'name' => $package['label'],
                    'description' => $package['description'],
                    'url' => $url,
                    'provider' => [
                        '@type' => 'Organization',
                        'name' => $settings->site_name,
                    ],
                ],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'name' => 'Paket Layanan '.$settings->site_name,
            'itemListElement' => $items,
        ];
    }

    /**
     * Build a BlogPosting schema for an individual blog post.
     *
     * @return array<string, mixed>
     */
    public static function blogPosting(Post $post, SiteSetting $settings, string $url): array
    {
        $publishedAt = ($post->published_at ?? $post->created_at)?->toIso8601String();
        $modifiedAt = ($post->updated_at ?? $post->published_at ?? $post->created_at)?->toIso8601String();
        $description = $post->meta_description
            ?: $post->excerpt
            ?: Str::limit(trim(strip_tags((string) $post->content)), 160);
        $image = $post->coverImageUrl() ?: $settings->ogImageUrl();

        $author = $post->author !== null
            ? [
                '@type' => 'Person',
                'name' => $post->author->name,
            ]
            : [
                '@type' => 'Organization',
                'name' => $settings->site_name,
            ];

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $post->meta_title ?: $post->title,
            'description' => $description,
            'url' => $url,
            'mainEntityOfPage' => [
                '@type' => 'WebPage',
                '@id' => $url,
            ],
            'image' => $image,
            'datePublished' => $publishedAt,
            'dateModified' => $modifiedAt,
            'inLanguage' => 'id-ID',
            'articleSection' => $post->category ?: 'Engineering',
            'keywords' => is_array($post->tags) && $post->tags !== [] ? implode(', ', $post->tags) : null,
            'author' => $author,
            'publisher' => [
                '@type' => 'Organization',
                '@id' => route('home').'#organization',
                'name' => $settings->site_name,
                'logo' => [
                    '@type' => 'ImageObject',
                    'url' => $settings->logoUrl(),
                ],
            ],
        ], static fn (mixed $value): bool => $value !== null && $value !== '');
    }

    /**
     * Build a CreativeWork schema for a portfolio case study page.
     *
     * @return array<string, mixed>
     */
    public static function projectCaseStudy(Project $project, SiteSetting $settings, string $url): array
    {
        $publishedAt = ($project->published_at ?? $project->created_at)?->toIso8601String();
        $modifiedAt = ($project->updated_at ?? $project->published_at ?? $project->created_at)?->toIso8601String();
        $description = $project->summary
            ?: Str::limit(trim(strip_tags((string) $project->description)), 160);

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'CreativeWork',
            'name' => $project->title,
            'description' => $description,
            'url' => $url,
            'image' => $project->coverImageUrl() ?: $settings->ogImageUrl(),
            'datePublished' => $publishedAt,
            'dateModified' => $modifiedAt,
            'inLanguage' => 'id-ID',
            'genre' => $project->category ?: 'Software Case Study',
            'keywords' => is_array($project->tech_stack) && $project->tech_stack !== [] ? implode(', ', $project->tech_stack) : null,
            'creator' => [
                '@type' => 'Organization',
                '@id' => route('home').'#organization',
                'name' => $settings->site_name,
            ],
        ], static fn (mixed $value): bool => $value !== null && $value !== '');
    }

    /**
     * Build a BreadcrumbList schema.
     *
     * @param  list<array{name: string, url: string}>  $items
     * @return array<string, mixed>|null
     */
    public static function breadcrumbs(array $items): ?array
    {
        if ($items === []) {
            return null;
        }

        $elements = [];
        foreach (array_values($items) as $index => $item) {
            $elements[] = [
                '@type' => 'ListItem',
                'position' => $index + 1,
                'name' => $item['name'],
                'item' => $item['url'],
            ];
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => $elements,
        ];
    }
}
