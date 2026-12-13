<?php

namespace App\Http\Requests\Orders;

use App\Enums\ServicePackage;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Normalize user input before validation.
     */
    protected function prepareForValidation(): void
    {
        $targetDate = trim((string) $this->input('target_date', ''));

        $this->merge([
            'name' => trim((string) $this->input('name', '')),
            'email' => strtolower(trim((string) $this->input('email', ''))),
            'whatsapp' => $this->normalizeWhatsapp((string) $this->input('whatsapp', '')),
            'package' => trim((string) $this->input('package', '')),
            'goal' => trim((string) $this->input('goal', '')),
            'budget_range' => trim((string) $this->input('budget_range', '')),
            'target_date' => $targetDate !== '' ? $targetDate : null,
            'utm_source' => trim((string) $this->input('utm_source', '')) ?: null,
            'utm_medium' => trim((string) $this->input('utm_medium', '')) ?: null,
            'utm_campaign' => trim((string) $this->input('utm_campaign', '')) ?: null,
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
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'string', 'email', 'max:180'],
            'whatsapp' => ['nullable', 'string', 'max:40'],
            'package' => ['required', Rule::enum(ServicePackage::class)],
            'goal' => ['required', 'string', 'min:10', 'max:4000'],
            'budget_range' => ['required', 'string', Rule::in(array_keys((array) config('packages.budget_ranges')))],
            'target_date' => ['nullable', 'date', 'after_or_equal:today'],
            'attachments' => ['nullable', 'array', 'max:2'],
            'attachments.*' => ['file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'consent' => ['accepted'],
            'utm_source' => ['nullable', 'string', 'max:120'],
            'utm_medium' => ['nullable', 'string', 'max:120'],
            'utm_campaign' => ['nullable', 'string', 'max:120'],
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
            'website.max' => 'Pengiriman tidak dapat diproses.',
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum benar.',
            'package.required' => 'Pilih jenis kebutuhan.',
            'package.enum' => 'Jenis kebutuhan tidak dikenali.',
            'goal.required' => 'Ceritakan hasil yang ingin dicapai.',
            'goal.min' => 'Tuliskan minimal 10 karakter supaya kami paham kebutuhannya.',
            'budget_range.required' => 'Pilih perkiraan anggaran.',
            'budget_range.in' => 'Rentang anggaran tidak dikenali.',
            'target_date.date' => 'Format tanggal belum benar.',
            'target_date.after_or_equal' => 'Target selesai tidak boleh di masa lalu.',
            'attachments.max' => 'Maksimal 2 lampiran.',
            'attachments.*.mimes' => 'Lampiran harus berupa PDF atau gambar (jpg, png, webp).',
            'attachments.*.max' => 'Ukuran tiap lampiran maksimal 5 MB.',
            'consent.accepted' => 'Persetujuan penggunaan data wajib dicentang.',
        ];
    }

    /**
     * Normalize an Indonesian phone number into the 62... format for wa.me links.
     */
    private function normalizeWhatsapp(string $value): ?string
    {
        $digits = preg_replace('/\D+/', '', $value) ?? '';

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            return '62'.substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62'.$digits;
        }

        return $digits;
    }
}
