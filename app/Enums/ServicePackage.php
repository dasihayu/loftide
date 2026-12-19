<?php

namespace App\Enums;

enum ServicePackage: string
{
    case BantuanTugas = 'bantuan-tugas';
    case DesainBrand = 'desain-brand';
    case AplikasiProfesional = 'aplikasi-profesional';
    case Vendor = 'vendor';
    case BelumYakin = 'belum-yakin';

    /**
     * Display label shown in forms, badges, filters, and reports.
     */
    public function label(): string
    {
        return match ($this) {
            self::BantuanTugas => 'Bantuan dan Tugas',
            self::DesainBrand => 'Desain dan Brand',
            self::AplikasiProfesional => 'Aplikasi Profesional',
            self::Vendor => 'Sewa sebagai Vendor',
            self::BelumYakin => 'Belum yakin, mohon arahan',
        };
    }

    /**
     * One-line package summary used on the public services page.
     */
    public function description(): string
    {
        return (string) $this->copy()['description'];
    }

    /**
     * Call to action label for the package card.
     */
    public function cta(): string
    {
        return (string) $this->copy()['cta'];
    }

    /**
     * Price basis copy for the package card.
     */
    public function basis(): string
    {
        return (string) $this->copy()['basis'];
    }

    /**
     * Delivery estimate copy for the package card.
     */
    public function timeline(): string
    {
        return (string) $this->copy()['timeline'];
    }

    /**
     * Deliverables included in the package.
     *
     * @return list<string>
     */
    public function includes(): array
    {
        return array_values((array) ($this->copy()['includes'] ?? []));
    }

    /**
     * Items explicitly excluded from the package.
     *
     * @return list<string>
     */
    public function excludes(): array
    {
        return array_values((array) ($this->copy()['excludes'] ?? []));
    }

    /**
     * Marketing copy for this package, sourced from config/packages.php.
     *
     * @return array<string, mixed>
     */
    public function copy(): array
    {
        return (array) config("packages.packages.{$this->value}", []);
    }

    /**
     * Package options keyed by stored value for dropdowns.
     *
     * @return array<string, string>
     */
    public static function options(bool $includeUndecided = true): array
    {
        $options = [];

        foreach (self::cases() as $package) {
            if (! $includeUndecided && $package === self::BelumYakin) {
                continue;
            }

            $options[$package->value] = $package->label();
        }

        return $options;
    }
}
