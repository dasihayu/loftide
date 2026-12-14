<?php

namespace App\Models;

use App\Enums\ServicePackage;
use App\Enums\TicketStatus;
use Database\Factories\SupportTicketFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

#[Fillable([
    'ticket_code',
    'public_token',
    'customer_name',
    'customer_email',
    'customer_phone',
    'subject',
    'category',
    'package',
    'status',
    'assigned_to',
    'order_id',
    'first_response_at',
    'resolved_at',
    'last_message_at',
])]
class SupportTicket extends Model
{
    /** @use HasFactory<SupportTicketFactory> */
    use HasFactory;

    public const SLA_FRT_SECONDS = 300;

    /**
     * Boot model defaults for ticket code and secure public token.
     */
    protected static function booted(): void
    {
        static::creating(static function (self $ticket): void {
            if (blank($ticket->public_token)) {
                $ticket->public_token = Str::random(64);
            }

            if (blank($ticket->ticket_code)) {
                $ticket->ticket_code = self::generateTicketCode();
            }

            if ($ticket->last_message_at === null) {
                $ticket->last_message_at = now();
            }
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => TicketStatus::class,
            'first_response_at' => 'datetime',
            'resolved_at' => 'datetime',
            'last_message_at' => 'datetime',
        ];
    }

    /**
     * CS agent assigned to this ticket.
     *
     * @return BelongsTo<User, $this>
     */
    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Messages exchanged inside this ticket.
     *
     * @return HasMany<SupportMessage, $this>
     */
    public function messages(): HasMany
    {
        return $this->hasMany(SupportMessage::class, 'ticket_id')->orderBy('id');
    }

    /**
     * Customer rating submitted for this ticket.
     *
     * @return HasOne<SupportRating, $this>
     */
    public function rating(): HasOne
    {
        return $this->hasOne(SupportRating::class, 'ticket_id');
    }

    /**
     * Order that produced this ticket, when converted from the order pipeline.
     *
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Display label for the selected service package (null for legacy tickets).
     */
    public function packageLabel(): ?string
    {
        return ServicePackage::tryFrom((string) $this->package)?->label();
    }

    /**
     * Scope tickets that require CS attention (open, in progress, waiting).
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('status', [
            TicketStatus::Open,
            TicketStatus::InProgress,
            TicketStatus::WaitingCustomer,
        ]);
    }

    /**
     * Scope unassigned active tickets.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeUnassigned(Builder $query): Builder
    {
        return $query->active()->whereNull('assigned_to');
    }

    /**
     * Scope tickets visible to a given staff/CS user: unassigned or claimed by them.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        return $query->where(static function (Builder $subQuery) use ($user): void {
            $subQuery->whereNull('assigned_to')
                ->orWhere('assigned_to', $user->id);
        });
    }

    /**
     * Determine whether this ticket has already been claimed by an agent.
     */
    public function isClaimed(): bool
    {
        return $this->assigned_to !== null;
    }

    /**
     * Determine whether this ticket is claimed by the given user.
     */
    public function isClaimedBy(User $user): bool
    {
        return $this->assigned_to !== null && (int) $this->assigned_to === (int) $user->id;
    }

    /**
     * Determine whether this ticket is already claimed by a different agent.
     */
    public function isClaimedByAnother(User $user): bool
    {
        return $this->assigned_to !== null && (int) $this->assigned_to !== (int) $user->id;
    }

    /**
     * Determine whether the given user is allowed to view this ticket in Support Desk.
     */
    public function isVisibleTo(User $user): bool
    {
        return ! $this->isClaimedByAnother($user);
    }

    /**
     * Generate a unique human-readable ticket code.
     */
    public static function generateTicketCode(): string
    {
        do {
            $code = 'LFT-'.strtoupper(Str::random(6));
        } while (self::query()->where('ticket_code', $code)->exists());

        return $code;
    }

    /**
     * Display label for the guest customer.
     */
    public function customerDisplayName(): string
    {
        return $this->customer_name ?: $this->customer_email;
    }

    /**
     * Determine whether this ticket can receive a customer rating.
     */
    public function canBeRated(): bool
    {
        return in_array($this->status, [TicketStatus::Resolved, TicketStatus::Closed], true)
            && ! $this->rating()->exists();
    }

    /**
     * Determine whether new chat messages are permitted.
     */
    public function isChatOpen(): bool
    {
        return $this->status !== TicketStatus::Closed;
    }

    /**
     * Calculate first response time in seconds.
     */
    public function firstResponseSeconds(): ?int
    {
        if ($this->first_response_at === null || $this->created_at === null) {
            return null;
        }

        return max(0, (int) $this->created_at->diffInSeconds($this->first_response_at));
    }

    /**
     * Calculate resolution time in seconds.
     */
    public function resolutionSeconds(): ?int
    {
        if ($this->resolved_at === null || $this->created_at === null) {
            return null;
        }

        return max(0, (int) $this->created_at->diffInSeconds($this->resolved_at));
    }

    /**
     * Format seconds into a readable duration string (e.g. 2m 15s, 1h 12m).
     */
    public static function formatDuration(?float $seconds): string
    {
        if ($seconds === null) {
            return '—';
        }

        $total = (int) round($seconds);
        if ($total < 60) {
            return "{$total}s";
        }

        $minutes = intdiv($total, 60);
        $remSeconds = $total % 60;

        if ($minutes < 60) {
            return $remSeconds > 0 ? "{$minutes}m {$remSeconds}s" : "{$minutes}m";
        }

        $hours = intdiv($minutes, 60);
        $remMinutes = $minutes % 60;

        return $remMinutes > 0 ? "{$hours}h {$remMinutes}m" : "{$hours}h";
    }

    /**
     * Serialize ticket status & metadata for realtime updates.
     *
     * @return array<string, mixed>
     */
    public function toRealtimePayload(): array
    {
        $this->loadMissing(['assignee', 'rating']);

        return [
            'id' => $this->id,
            'ticket_code' => $this->ticket_code,
            'public_token' => $this->public_token,
            'subject' => $this->subject,
            'category' => $this->category,
            'package' => $this->package,
            'package_label' => $this->packageLabel(),
            'customer_name' => $this->customerDisplayName(),
            'customer_email' => $this->customer_email,
            'customer_phone' => $this->customer_phone,
            'status' => $this->status->value,
            'status_label' => $this->status->label(),
            'status_dot_class' => $this->status->dotClass(),
            'status_text_class' => $this->status->textClass(),
            'assigned_to' => $this->assigned_to,
            'is_claimed' => $this->isClaimed(),
            'assignee_name' => $this->assignee?->name,
            'can_be_rated' => $this->canBeRated(),
            'is_chat_open' => $this->isChatOpen(),
            'rating_score' => $this->rating?->score,
            'last_message_at' => $this->last_message_at?->toIso8601String(),
            'last_message_human' => $this->last_message_at?->diffForHumans(short: true),
        ];
    }
}
