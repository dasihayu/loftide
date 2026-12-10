<?php

namespace App\Http\Requests\Projects;

use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class UpdateProjectRequest extends FormRequest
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
            'is_featured' => $this->boolean('is_featured'),
            'remove_cover_image' => $this->boolean('remove_cover_image'),
            'sort_order' => $this->filled('sort_order') ? (int) $this->input('sort_order') : 0,
        ];

        if ($this->has('tech_stack_input')) {
            $normalized['tech_stack'] = $this->parseTechStack((string) $this->input('tech_stack_input', ''));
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
        /** @var Project $project */
        $project = $this->route('project');

        return [
            'title' => ['required', 'string', 'max:160'],
            'slug' => [
                'required',
                'string',
                'max:180',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('projects', 'slug')->ignore($project->id),
            ],
            'client_name' => ['nullable', 'string', 'max:120'],
            'category' => ['nullable', 'string', 'max:80'],
            'summary' => ['nullable', 'string', 'max:500'],
            'description' => ['nullable', 'string', 'max:20000'],
            'tech_stack' => ['nullable', 'array', 'max:15'],
            'tech_stack.*' => ['string', 'max:40'],
            'live_url' => ['nullable', 'url:http,https', 'max:255'],
            'repository_url' => ['nullable', 'url:http,https', 'max:255'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_cover_image' => ['boolean'],
            'status' => ['required', Rule::enum(ProjectStatus::class)],
            'is_featured' => ['boolean'],
            'sort_order' => ['integer', 'min:0', 'max:9999'],
        ];
    }

    /**
     * Convert a comma-separated tech stack string into a normalized list.
     *
     * @return list<string>
     */
    private function parseTechStack(string $raw): array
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
