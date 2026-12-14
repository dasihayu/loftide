<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case Draft = 'draft';
    case Published = 'published';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::Published => 'Dipublikasikan',
            self::Archived => 'Diarsipkan',
        };
    }

    public function dotClass(): string
    {
        return match ($this) {
            self::Published => 'bg-success',
            self::Draft => 'bg-primary-400',
            self::Archived => 'bg-line-strong',
        };
    }

    public function textClass(): string
    {
        return match ($this) {
            self::Published => 'text-success',
            self::Draft => 'text-primary-700',
            self::Archived => 'text-ink-muted',
        };
    }
}
