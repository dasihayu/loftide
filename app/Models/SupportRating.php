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
     * Indonesian display labels for quick-select CS rating tags.
     *
     * @var array<string, string>
     */
    public const TAG_LABELS = [
        'Fast Response' => 'Respons Cepat',
        'Clear Solution' => 'Solusi Jelas',
        'Friendly' => 'Ramah',
        'Knowledgeable' => 'Menguasai Materi',
        'Patient' => 'Sabar dan Telaten',
    ];

    /**
     * Resolve the Indonesian display label for a stored rating tag.
     */
    public static function tagLabel(string $tag): string
    {
        return self::TAG_LABELS[$tag] ?? $tag;
    }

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
