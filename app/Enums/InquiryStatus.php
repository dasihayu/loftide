<?php

namespace App\Enums;

enum InquiryStatus: string
{
    case Unread = 'unread';
    case Read = 'read';
    case Replied = 'replied';
    case Archived = 'archived';

    public function label(): string
    {
        return match ($this) {
            self::Unread => 'Belum dibaca',
            self::Read => 'Sudah dibaca',
            self::Replied => 'Sudah dibalas',
            self::Archived => 'Diarsipkan',
        };
    }

    public function dotClass(): string
    {
        return match ($this) {
            self::Unread => 'bg-danger',
            self::Read => 'bg-primary-400',
            self::Replied => 'bg-success',
            self::Archived => 'bg-line-strong',
        };
    }

    public function textClass(): string
    {
        return match ($this) {
            self::Unread => 'text-danger',
            self::Read => 'text-primary-700',
            self::Replied => 'text-success',
            self::Archived => 'text-ink-muted',
        };
    }
}
