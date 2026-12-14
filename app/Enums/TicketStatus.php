<?php

namespace App\Enums;

enum TicketStatus: string
{
    case Open = 'open';
    case InProgress = 'in_progress';
    case WaitingCustomer = 'waiting_customer';
    case Resolved = 'resolved';
    case Closed = 'closed';

    public function label(): string
    {
        return match ($this) {
            self::Open => 'Baru',
            self::InProgress => 'Sedang diproses',
            self::WaitingCustomer => 'Menunggu pelanggan',
            self::Resolved => 'Selesai',
            self::Closed => 'Ditutup',
        };
    }

    public function dotClass(): string
    {
        return match ($this) {
            self::Open => 'bg-danger',
            self::InProgress => 'bg-primary',
            self::WaitingCustomer => 'bg-primary-400',
            self::Resolved => 'bg-success',
            self::Closed => 'bg-line-strong',
        };
    }

    public function textClass(): string
    {
        return match ($this) {
            self::Open => 'text-danger',
            self::InProgress => 'text-primary',
            self::WaitingCustomer => 'text-primary-600',
            self::Resolved => 'text-success',
            self::Closed => 'text-ink-muted',
        };
    }
}
