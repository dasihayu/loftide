<?php

namespace App\Http\Requests\Posts;

use App\Enums\PostStatus;
use App\Models\Post;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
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
        $rawSlug = trim((string) $this->input('slug', ''));
        $slugSource = $rawSlug !== '' ? $rawSlug : (string) $this->input('title', '');

        $normalized = [
            'slug' => Str::slug($slugSource),
            'remove_cover_image' => $this->boolean('remove_cover_image'),
            'published_at' => $this->filled('published_at') ? $this->input('published_at') : null,
        ];

        if ($this->has('tags_input')) {
            $normalized['tags'] = $this->parseTags((string) $this->input('tags_input', ''));
        }

        $this->merge($normalized);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        /** @var Post $post */
        $post = $this->route('post');

        return [
            'title' => ['required', 'string', 'max:180'],
            'slug' => [
                'required',
                'string',
                'max:200',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('posts', 'slug')->ignore($post->id),
            ],
            'excerpt' => ['nullable', 'string', 'max:500'],
            'content' => ['nullable', 'string', 'max:100000'],
            'category' => ['nullable', 'string', 'max:80'],
            'tags' => ['nullable', 'array', 'max:10'],
            'tags.*' => ['string', 'max:40'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_cover_image' => ['boolean'],
            'meta_title' => ['nullable', 'string', 'max:160'],
            'meta_description' => ['nullable', 'string', 'max:320'],
            'status' => ['required', Rule::enum(PostStatus::class)],
            'published_at' => [
                'nullable',
                'date',
                Rule::requiredIf(fn (): bool => $this->input('status') === PostStatus::Scheduled->value),
            ],
        ];
    }

    /**
     * Convert a comma-separated tags string into a normalized list.
     *
     * @return list<string>
     */
    private function parseTags(string $raw): array
    {
        if (trim($raw) === '') {
            return [];
        }

        return array_values(array_unique(array_filter(
            array_map(static fn (string $tag): string => trim($tag), explode(',', $raw)),
            static fn (string $tag): bool => $tag !== '',
        )));
    }
}
