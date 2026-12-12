<?php

namespace App\Models;

use Database\Factories\SupportRatingFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'ticket_id',
    'agent_id',
    'score',
    'tags',
    'feedback',
    'rated_at',
])]
class SupportRating extends Model
{
    /** @use HasFactory<SupportRatingFactory> */
    use HasFactory;

    /**
     * Available quick-select CS rating tags.
     *
     * @var list<string>
     */
    public const AVAILABLE_TAGS = [
        'Fast Response',
        'Clear Solution',
        'Friendly',
        'Knowledgeable',
        'Patient',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'score' => 'integer',
            'tags' => 'array',
            'rated_at' => 'datetime',
        ];
    }

    /**
     * Ticket this rating belongs to.
     *
     * @return BelongsTo<SupportTicket, $this>
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(SupportTicket::class, 'ticket_id');
    }

    /**
     * CS agent evaluated by this rating.
     *
     * @return BelongsTo<User, $this>
     */
    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
    }
}
