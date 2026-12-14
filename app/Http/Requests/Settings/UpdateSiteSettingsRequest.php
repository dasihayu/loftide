<?php

namespace App\Http\Requests\Settings;

use App\Enums\ServicePackage;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteSettingsRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        $urlFields = [
            'instagram_url',
            'dribbble_url',
            'behance_url',
            'linkedin_url',
            'github_url',
            'x_url',
            'youtube_url',
            'tiktok_url',
        ];

        $normalized = [
            'whatsapp_enabled' => $this->boolean('whatsapp_enabled'),
            'live_support_enabled' => $this->boolean('live_support_enabled'),
            'contact_form_enabled' => $this->boolean('contact_form_enabled'),
            'remove_logo' => $this->boolean('remove_logo'),
            'remove_favicon' => $this->boolean('remove_favicon'),
            'remove_og_image' => $this->boolean('remove_og_image'),
        ];

        foreach ($urlFields as $field) {
            if ($this->has($field)) {
                $value = trim((string) $this->input($field, ''));
                $normalized[$field] = $value !== '' ? $value : null;
            }
        }

        if ($this->has('capabilities') && is_array($this->input('capabilities'))) {
            $parsed = [];
            foreach ($this->input('capabilities') as $item) {
                if (! is_array($item)) {
                    continue;
                }

                $title = trim((string) ($item['title'] ?? ''));
                $description = trim((string) ($item['description'] ?? ''));
                $tagsRaw = (string) ($item['tags_input'] ?? '');

                if ($title === '' && $description === '' && trim($tagsRaw) === '') {
                    continue;
                }

                $tags = array_values(array_unique(array_filter(
                    array_map(static fn (string $tag): string => trim($tag), explode(',', $tagsRaw)),
                    static fn (string $tag): bool => $tag !== '',
                )));

                $parsed[] = [
                    'title' => $title,
                    'description' => $description,
                    'tags' => array_slice($tags, 0, 8),
                ];
            }

            $normalized['parsed_capabilities'] = $parsed;
        }

        if ($this->has('package_prices')) {
            $prices = $this->input('package_prices', []);
            $prices = is_array($prices) ? $prices : [];
            $normalized['package_prices'] = [];

            foreach (ServicePackage::cases() as $package) {
                $normalized['package_prices'][$package->value] = trim((string) ($prices[$package->value] ?? ''));
            }
        }

        $this->merge($normalized);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'site_name' => ['required', 'string', 'max:80'],
            'site_subtitle' => ['required', 'string', 'max:80'],
            'tagline' => ['required', 'string', 'max:120'],
            'services_line' => ['required', 'string', 'max:180'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'favicon' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,ico', 'max:2048'],
            'og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_logo' => ['boolean'],
            'remove_favicon' => ['boolean'],
            'remove_og_image' => ['boolean'],

            'meta_title' => ['required', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'meta_keywords' => ['nullable', 'string', 'max:255'],

            'hero_headline' => ['required', 'string', 'max:180'],
            'hero_description' => ['nullable', 'string', 'max:1000'],
            'hero_primary_cta_label' => ['required', 'string', 'max:60'],
            'hero_secondary_cta_label' => ['required', 'string', 'max:60'],
            'capabilities_heading' => ['required', 'string', 'max:160'],
            'capabilities_description' => ['nullable', 'string', 'max:1000'],
            'parsed_capabilities' => ['nullable', 'array', 'max:8'],
            'parsed_capabilities.*.title' => ['required', 'string', 'max:100'],
            'parsed_capabilities.*.description' => ['nullable', 'string', 'max:400'],
            'parsed_capabilities.*.tags' => ['nullable', 'array', 'max:8'],
            'parsed_capabilities.*.tags.*' => ['string', 'max:40'],
            'package_prices' => ['nullable', 'array'],
            'package_prices.*' => ['nullable', 'string', 'max:60'],
            'contact_heading' => ['required', 'string', 'max:160'],
            'contact_description' => ['nullable', 'string', 'max:1000'],
            'footer_description' => ['nullable', 'string', 'max:300'],

            'contact_email' => ['required', 'string', 'email', 'max:180'],
            'location' => ['required', 'string', 'max:120'],
            'location_detail' => ['nullable', 'string', 'max:180'],
            'whatsapp_number' => ['nullable', 'string', 'max:40'],
            'whatsapp_message' => ['nullable', 'string', 'max:255'],
            'whatsapp_enabled' => ['boolean'],
            'live_support_enabled' => ['boolean'],
            'contact_form_enabled' => ['boolean'],

            'instagram_url' => ['nullable', 'url:http,https', 'max:255'],
            'dribbble_url' => ['nullable', 'url:http,https', 'max:255'],
            'behance_url' => ['nullable', 'url:http,https', 'max:255'],
            'linkedin_url' => ['nullable', 'url:http,https', 'max:255'],
            'github_url' => ['nullable', 'url:http,https', 'max:255'],
            'x_url' => ['nullable', 'url:http,https', 'max:255'],
            'youtube_url' => ['nullable', 'url:http,https', 'max:255'],
            'tiktok_url' => ['nullable', 'url:http,https', 'max:255'],
        ];
    }
}
