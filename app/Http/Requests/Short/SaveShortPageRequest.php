<?php

namespace App\Http\Requests\Short;

use App\Models\ShortPage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SaveShortPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->has('slug')) {
            $this->merge([
                'slug' => Str::slug((string) $this->input('slug')),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var ShortPage|null $page */
        $page = $this->route('shortPage');

        return [
            'title' => ['required', 'string', 'max:120'],
            'slug' => [
                'required',
                'string',
                'max:80',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('short_pages', 'slug')->ignore($page?->id),
            ],
            'is_home' => ['sometimes', 'boolean'],
            'is_published' => ['sometimes', 'boolean'],
            'show_branding' => ['sometimes', 'boolean'],
            'profile' => ['required', 'array'],
            'profile.name' => ['required', 'string', 'max:100'],
            'profile.handle' => ['nullable', 'string', 'max:80'],
            'profile.bio' => ['nullable', 'string', 'max:600'],
            'profile.avatar' => ['nullable', 'string', 'max:500'],
            'profile.banner' => ['nullable', 'string', 'max:500'],
            'profile.verified' => ['sometimes', 'boolean'],
            'profile.location' => ['nullable', 'string', 'max:100'],
            'profile.roleTag' => ['nullable', 'string', 'max:80'],
            'profile.stats' => ['nullable', 'array'],
            'profile.socials' => ['nullable', 'array'],
            'profile.whatsappFab' => ['nullable', 'array'],
            'theme' => ['required', 'array'],
            'theme.id' => ['nullable', 'string', 'max:60'],
            'theme.name' => ['nullable', 'string', 'max:80'],
            'theme.tagline' => ['nullable', 'string', 'max:160'],
            'theme.layoutStyle' => ['nullable', Rule::in(['floating', 'storefront'])],
            'theme.mode' => ['required', Rule::in(['light', 'dark'])],
            'theme.fontFamily' => ['required', Rule::in(['jakarta', 'space', 'playfair', 'mono'])],
            'theme.buttonStyle' => ['required', Rule::in(['filled', 'outline', 'soft', 'glass', 'brutalist'])],
            'theme.radius' => ['required', Rule::in(['none', 'md', 'xl', 'full'])],
            'theme.shadow' => ['required', Rule::in(['none', 'soft', 'elevated', 'brutal'])],
            'theme.background' => ['required', 'array'],
            'theme.colors' => ['required', 'array'],
            'blocks' => ['present', 'array'],
            'seo' => ['nullable', 'array'],
            'seo.title' => ['nullable', 'string', 'max:160'],
            'seo.description' => ['nullable', 'string', 'max:320'],
        ];
    }
}
