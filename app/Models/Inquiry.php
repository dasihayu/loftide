<?php

namespace App\Models;

use App\Enums\InquiryStatus;
use Database\Factories\InquiryFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'name',
    'email',
    'company',
    'subject',
    'message',
    'status',
    'replied_by',
    'reply_subject',
    'reply_body',
    'read_at',
    'replied_at',
])]
class Inquiry extends Model
{
    /** @use HasFactory<InquiryFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => InquiryStatus::class,
            'read_at' => 'datetime',
            'replied_at' => 'datetime',
        ];
    }

    /**
     * Get the user who replied to this inquiry.
     *
     * @return BelongsTo<User, $this>
     */
    public function replier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'replied_by');
    }

    /**
     * Scope a query to only include unread inquiries.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeUnread(Builder $query): Builder
    {
        return $query->where('status', InquiryStatus::Unread);
    }

    /**
     * Scope a query ordered with newest inquiries first.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('created_at');
    }

    /**
     * Build the default reply subject line.
     */
    public function defaultReplySubject(): string
    {
        if (str_starts_with(strtolower($this->subject), 're:')) {
            return $this->subject;
        }

        return 'Re: '.$this->subject;
    }
}
