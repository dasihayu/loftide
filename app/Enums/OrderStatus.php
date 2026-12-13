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
