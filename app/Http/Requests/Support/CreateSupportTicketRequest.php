<?php

namespace App\Http\Requests\Support;

use App\Enums\ServicePackage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CreateSupportTicketRequest extends FormRequest
{
    /**
     * Support topics shown in the public ticket form.
     *
     * @var list<string>
     */
    public const CATEGORIES = [
        'Project Inquiry',
        'Technical Support',
        'UI/UX & Design',
        'Billing',
        'General',
    ];

    /**
     * Indonesian display labels for support categories.
     *
     * @var array<string, string>
     */
    public const CATEGORY_LABELS = [
        'Project Inquiry' => 'Konsultasi Proyek',
        'Technical Support' => 'Bantuan Teknis',
        'UI/UX & Design' => 'UI/UX dan Desain',
        'UI/UX & Desain' => 'UI/UX dan Desain',
        'Billing' => 'Penagihan dan Pembayaran',
        'General' => 'Pertanyaan Umum',
    ];

    /**
     * Resolve the Indonesian display label for a category key.
     */
    public static function categoryLabel(string $category): string
    {
        return self::CATEGORY_LABELS[$category] ?? $category;
    }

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
        $message = trim((string) $this->input('message', ''));
        $subject = trim((string) $this->input('subject', ''));

        if ($subject === '' && $this->input('source') === 'widget' && $message !== '') {
            $subject = Str::limit(preg_replace('/\s+/', ' ', $message) ?? $message, 80);
        }

        $this->merge([
            'customer_name' => trim((string) $this->input('customer_name', '')) ?: null,
            'customer_email' => strtolower(trim((string) $this->input('customer_email', ''))),
            'customer_phone' => trim((string) $this->input('customer_phone', '')),
            'category' => trim((string) $this->input('category', 'General')) ?: 'General',
            'package' => trim((string) $this->input('package', ServicePackage::BelumYakin->value)) ?: ServicePackage::BelumYakin->value,
            'subject' => $subject,
            'message' => $message,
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
            'category' => ['required', 'string', Rule::in(self::CATEGORIES)],
            'package' => ['nullable', Rule::enum(ServicePackage::class)],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:3', 'max:4000'],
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
            'package.enum' => 'Jenis kebutuhan tidak dikenali.',
        ];
    }
}
