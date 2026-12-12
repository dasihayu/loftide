<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'admin';
    case Cs = 'cs';

    public function label(): string
    {
        return match ($this) {
            self::Admin => 'Admin',
            self::Cs => 'Customer Support',
        };
    }
}
