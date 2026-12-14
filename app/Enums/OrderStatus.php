<?php

namespace App\Enums;

enum OrderStatus: string
{
    case Baru = 'baru';
    case Dihubungi = 'dihubungi';
    case PenawaranDikirim = 'penawaran_dikirim';
    case Deal = 'deal';
    case Batal = 'batal';

    /**
     * Display label for the order pipeline status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Baru => 'Baru',
            self::Dihubungi => 'Dihubungi',
            self::PenawaranDikirim => 'Penawaran dikirim',
            self::Deal => 'Deal',
            self::Batal => 'Batal',
        };
    }

    /**
     * Customer-facing explanation for the current order status.
     */
    public function description(): string
    {
        return match ($this) {
            self::Baru => 'Pesanan Anda sudah masuk dan sedang ditinjau. Tim kami akan segera menghubungi Anda di kontak yang Anda kirimkan kepada kami.',
            self::Dihubungi => 'Tim kami sudah menghubungi Anda di kontak yang Anda kirimkan kepada kami. Silakan periksa pesan dari kami untuk melanjutkan pembahasan kebutuhan Anda.',
            self::PenawaranDikirim => 'Penawaran dan rincian lingkup pekerjaan sudah kami kirimkan ke kontak yang Anda berikan. Silakan tinjau dan kabari kami bila ada penyesuaian.',
            self::Deal => 'Pesanan Anda telah disepakati dan masuk tahap pengerjaan. Tim kami akan menyampaikan langkah kerja serta pembaruan progres melalui kontak Anda.',
            self::Batal => 'Pesanan ini telah dibatalkan dan ditutup. Hubungi kami kembali atau buat pesanan baru bila ingin melanjutkan kebutuhan lainnya.',
        };
    }

    /**
     * Tailwind background class for the status dot.
     */
    public function dotClass(): string
    {
        return match ($this) {
            self::Baru => 'bg-danger',
            self::Dihubungi => 'bg-primary-400',
            self::PenawaranDikirim => 'bg-primary',
            self::Deal => 'bg-success',
            self::Batal => 'bg-line-strong',
        };
    }

    /**
     * Tailwind text class for the status label.
     */
    public function textClass(): string
    {
        return match ($this) {
            self::Baru => 'text-danger',
            self::Dihubungi => 'text-primary-600',
            self::PenawaranDikirim => 'text-primary',
            self::Deal => 'text-success',
            self::Batal => 'text-ink-muted',
        };
    }

    /**
     * Customer-facing Tailwind background class for the status dot.
     */
    public function publicDotClass(): string
    {
        return match ($this) {
            self::Baru => 'bg-primary',
            self::Dihubungi => 'bg-primary-400',
            self::PenawaranDikirim => 'bg-primary',
            self::Deal => 'bg-success',
            self::Batal => 'bg-line-strong',
        };
    }

    /**
     * Customer-facing Tailwind text class for the status label.
     */
    public function publicTextClass(): string
    {
        return match ($this) {
            self::Baru => 'text-primary',
            self::Dihubungi => 'text-primary-600',
            self::PenawaranDikirim => 'text-primary',
            self::Deal => 'text-success',
            self::Batal => 'text-ink-muted',
        };
    }

    /**
     * Status options keyed by stored value for dropdowns and filters.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $status) {
            $options[$status->value] = $status->label();
        }

        return $options;
    }
}
