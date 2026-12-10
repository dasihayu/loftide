<?php

namespace App\Models;

use App\Enums\PostStatus;
use Database\Factories\PostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

#[Fillable([
    'author_id',
    'title',
    'slug',
    'excerpt',
    'content',
    'category',
    'tags',
    'cover_image',
    'meta_title',
    'meta_description',
    'reading_time_minutes',
    'status',
    'published_at',
])]
class Post extends Model
{
    /** @use HasFactory<PostFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tags' => 'array',
            'reading_time_minutes' => 'integer',
            'status' => PostStatus::class,
            'published_at' => 'datetime',
        ];
    }

    /**
     * Get the author of the blog post.
     *
     * @return BelongsTo<User, $this>
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /**
     * Scope a query to only include published posts.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('status', PostStatus::Published);
    }

    /**
     * Scope a query to posts missing SEO description or cover/OG image.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeMissingSeo(Builder $query): Builder
    {
        return $query->where(function (Builder $subQuery): void {
            $subQuery->whereNull('cover_image')
                ->orWhere('cover_image', '')
                ->orWhereNull('meta_description')
                ->orWhere('meta_description', '');
        });
    }

    /**
     * Scope a query ordered with the most recent posts first.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeLatestFirst(Builder $query): Builder
    {
        return $query->orderByDesc('published_at')->orderByDesc('updated_at');
    }

    /**
     * Get the public URL for the cover / OG image, if present.
     */
    public function coverImageUrl(): ?string
    {
        if (! $this->cover_image) {
            return null;
        }

        return Storage::disk('public')->url($this->cover_image);
    }

    /**
     * Format tags as a comma-separated string for form inputs.
     */
    public function tagsAsString(): string
    {
        if (! is_array($this->tags) || $this->tags === []) {
            return '';
        }

        return implode(', ', $this->tags);
    }

    /**
     * Determine whether the post is missing essential SEO / OG metadata.
     */
    public function hasMissingSeoMeta(): bool
    {
        return blank($this->cover_image) || blank($this->meta_description);
    }

    /**
     * Estimate reading time in minutes from article body content.
     */
    public static function estimateReadingTime(?string $content): int
    {
        $plain = trim(strip_tags((string) $content));
        if ($plain === '') {
            return 1;
        }

        $wordCount = str_word_count($plain);

        return max(1, (int) ceil($wordCount / 200));
    }
}
