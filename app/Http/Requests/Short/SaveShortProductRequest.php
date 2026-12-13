<?php

namespace App\Http\Requests\Short;

use App\Models\ShortProduct;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SaveShortProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $slugSource = (string) ($this->input('slug') ?: $this->input('title'));
        if ($slugSource !== '') {
            $this->merge([
                'slug' => Str::slug($slugSource),
            ]);
        }
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var ShortProduct|null $product */
        $product = $this->route('shortProduct');

        return [
            'title' => ['required', 'string', 'max:160'],
            'slug' => [
                'required',
                'string',
                'max:100',
                'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/',
                Rule::unique('short_products', 'slug')->ignore($product?->id),
            ],
            'subtitle' => ['nullable', 'string', 'max:200'],
            'category' => ['required', Rule::in(['Digital Product', 'Template', 'Course', '1:1 Session', 'Merch', 'Event'])],
            'price' => ['required', 'integer', 'min:0'],
            'original_price' => ['nullable', 'integer', 'min:0'],
            'is_free' => ['sometimes', 'boolean'],
            'thumbnail' => ['nullable', 'string', 'max:500'],
            'badge' => ['nullable', 'string', 'max:40'],
            'stock_left' => ['nullable', 'integer', 'min:0'],
            'sold_count' => ['nullable', 'integer', 'min:0'],
            'rating' => ['nullable', 'numeric', 'min:0', 'max:5'],
            'description' => ['required', 'string', 'max:3000'],
            'highlights' => ['present', 'array'],
            'highlights.*' => ['string', 'max:200'],
            'delivery_url' => ['nullable', 'string', 'max:500'],
            'whatsapp_url' => ['nullable', 'string', 'max:500'],
            'is_active' => ['sometimes', 'boolean'],
        ];
    }
}
