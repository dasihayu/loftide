<?php

namespace App\Http\Requests\Support;

use Illuminate\Foundation\Http\FormRequest;

class SendSupportMessageRequest extends FormRequest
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
        $body = trim((string) $this->input('body', ''));

        $this->merge([
            'body' => $body !== '' ? $body : null,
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
            'body' => ['required_without:attachment', 'nullable', 'string', 'max:4000'],
            'attachment' => ['nullable', 'file', 'max:5120', 'mimes:jpg,jpeg,png,webp,gif,pdf,doc,docx,zip,txt'],
        ];
    }

    /**
     * Custom validation messages in Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'body.required_without' => 'Tulis pesan atau pilih lampiran terlebih dahulu.',
            'body.max' => 'Pesan maksimal 4.000 karakter.',
            'attachment.file' => 'Lampiran harus berupa file yang valid.',
            'attachment.max' => 'Ukuran lampiran maksimal 5 MB.',
            'attachment.mimes' => 'Format lampiran yang didukung: JPG, PNG, WEBP, GIF, PDF, DOC, DOCX, ZIP, atau TXT.',
        ];
    }
}
