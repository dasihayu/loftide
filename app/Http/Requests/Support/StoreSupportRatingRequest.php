<?php

namespace App\Http\Requests\Support;

use App\Models\SupportRating;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSupportRatingRequest extends FormRequest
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
        $this->merge([
            'feedback' => trim((string) $this->input('feedback', '')) ?: null,
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'score' => ['required', 'integer', 'between:1,5'],
            'tags' => ['nullable', 'array', 'max:5'],
            'tags.*' => ['string', Rule::in(SupportRating::AVAILABLE_TAGS)],
            'feedback' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
