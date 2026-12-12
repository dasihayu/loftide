<?php

namespace App\Http\Requests\Support;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreateSupportTicketRequest extends FormRequest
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
            'customer_name' => trim((string) $this->input('customer_name', '')) ?: null,
            'customer_email' => strtolower(trim((string) $this->input('customer_email', ''))),
            'customer_phone' => trim((string) $this->input('customer_phone', '')),
            'subject' => trim((string) $this->input('subject', '')),
            'category' => trim((string) $this->input('category', 'General')) ?: 'General',
            'message' => trim((string) $this->input('message', '')),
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
            'website' => ['nullable', 'max:0'],
            'customer_name' => ['nullable', 'string', 'max:120'],
            'customer_email' => ['required', 'string', 'email', 'max:180'],
            'customer_phone' => ['required', 'string', 'min:7', 'max:40'],
            'category' => ['required', 'string', Rule::in([
                'Project Inquiry',
                'Technical Support',
                'UI/UX & Design',
                'Billing',
                'General',
            ])],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:3', 'max:4000'],
        ];
    }
}
