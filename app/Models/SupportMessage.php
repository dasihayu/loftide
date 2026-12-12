<?php

namespace App\Models;

use App\Enums\MessageSenderType;
use Database\Factories\SupportMessageFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'ticket_id',
    'sender_type',
    'sender_id',
    'body',
    'read_at',
])]
class SupportMessage extends Model
{
    /** @use HasFactory<SupportMessageFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sender_type' => MessageSenderType::class,
            'read_at' => 'datetime',
        ];
    }

    /**
     * Parent support ticket.
     *
     * @return BelongsTo<SupportTicket, $this>
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(SupportTicket::class, 'ticket_id');
    }

    /**
     * CS user who sent the message, if sent by an agent.
     *
     * @return BelongsTo<User, $this>
     */
    public function sender(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Serialize message for realtime Reverb broadcasts and JSON responses.
     *
     * @return array<string, mixed>
     */
    public function toChatPayload(): array
    {
        $this->loadMissing(['sender', 'ticket']);

        $senderName = match ($this->sender_type) {
            MessageSenderType::Agent => $this->sender?->name ?? 'Loftide Support',
            MessageSenderType::Customer => $this->ticket?->customerDisplayName() ?? 'Customer',
            MessageSenderType::System => 'System',
        };

        return [
            'id' => $this->id,
            'ticket_id' => $this->ticket_id,
            'sender_type' => $this->sender_type->value,
            'sender_name' => $senderName,
            'body' => $this->body,
            'created_at' => $this->created_at?->toIso8601String(),
            'time_label' => $this->created_at?->format('H:i'),
        ];
    }
}
