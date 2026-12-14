<?php

namespace App\Enums;

enum PostStatus: string
{
    case Draft = 'draft';
    case Scheduled = 'scheduled';
    case Published = 'published';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::Scheduled => 'Terjadwal',
            self::Published => 'Dipublikasikan',
        };
    }

    public function dotClass(): string
    {
        return match ($this) {
            self::Published => 'bg-success',
            self::Scheduled => 'bg-primary-400',
            self::Draft => 'bg-line-strong',
        };
    }

    public function textClass(): string
    {
        return match ($this) {
            self::Published => 'text-success',
            self::Scheduled => 'text-primary-700',
            self::Draft => 'text-ink-muted',
        };
    }
}
