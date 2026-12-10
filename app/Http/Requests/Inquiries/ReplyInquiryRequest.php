<?php

namespace App\Http\Requests\Inquiries;

use App\Support\HtmlSanitizer;
use Illuminate\Foundation\Http\FormRequest;

class ReplyInquiryRequest extends FormRequest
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
            'reply_subject' => trim((string) $this->input('reply_subject', '')),
            'reply_body' => HtmlSanitizer::clean($this->input('reply_body')),
        ]);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'reply_subject' => ['required', 'string', 'max:180'],
            'reply_body' => ['required', 'string', 'max:20000'],
        ];
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'reply_body.required' => 'Please enter a reply message before sending.',
        ];
    }
}
