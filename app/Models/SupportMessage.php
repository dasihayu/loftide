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
    'attachment_path',
    'attachment_name',
    'attachment_mime',
    'attachment_size',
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
            'attachment_size' => 'integer',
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
     * Determine whether this message carries a file attachment.
     */
    public function hasAttachment(): bool
    {
        return filled($this->attachment_path) && filled($this->attachment_name);
    }

    /**
     * Determine whether the attached file is an inline-renderable image.
     */
    public function isImageAttachment(): bool
    {
        return $this->hasAttachment()
            && str_starts_with(strtolower((string) $this->attachment_mime), 'image/');
    }

    /**
     * Human-readable file size for chat bubbles.
     */
    public function humanAttachmentSize(): string
    {
        $bytes = max(0, (int) $this->attachment_size);

        if ($bytes < 1024) {
            return "{$bytes} B";
        }

        if ($bytes < 1024 * 1024) {
            return number_format($bytes / 1024, 1).' KB';
        }

        return number_format($bytes / (1024 * 1024), 1).' MB';
    }

    /**
     * Serialize attachment metadata for customer and agent chat consumers.
     *
     * @return array{name: string, mime: string, size: int, human_size: string, is_image: bool, customer_url: string, agent_url: string}|null
     */
    public function attachmentPayload(): ?array
    {
        if (! $this->hasAttachment() || $this->ticket === null) {
            return null;
        }

        return [
            'name' => (string) $this->attachment_name,
            'mime' => (string) ($this->attachment_mime ?? 'application/octet-stream'),
            'size' => (int) ($this->attachment_size ?? 0),
            'human_size' => $this->humanAttachmentSize(),
            'is_image' => $this->isImageAttachment(),
            'customer_url' => route('support.attachments.show', [$this->ticket, $this]),
            'agent_url' => route('dashboard.support.attachments.show', [$this->ticket, $this]),
        ];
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
            MessageSenderType::Customer => $this->ticket?->customerDisplayName() ?? 'Pelanggan',
            MessageSenderType::System => 'Sistem',
        };

        return [
            'id' => $this->id,
            'ticket_id' => $this->ticket_id,
            'sender_type' => $this->sender_type->value,
            'sender_name' => $senderName,
            'body' => $this->body,
            'attachment' => $this->attachmentPayload(),
            'created_at' => $this->created_at?->toIso8601String(),
            'time_label' => $this->created_at?->format('H:i'),
        ];
    }
}
