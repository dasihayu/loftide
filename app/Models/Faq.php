<?php

namespace App\Models;

use Database\Factories\FaqFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

#[Fillable([
    'question',
    'answer',
    'sort_order',
    'is_active',
])]
class Faq extends Model
{
    /** @use HasFactory<FaqFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Scope a query to only include active FAQs visible on the public site.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope a query ordered by sort priority and creation order.
     *
     * @param  Builder<self>  $query
     * @return Builder<self>
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    /**
     * Retrieve the ordered active FAQ items for public pages, falling back to config only when unseeded.
     *
     * @return list<array{question: string, answer: string}>
     */
    public static function publicList(): array
    {
        if (Schema::hasTable('faqs') && self::query()->exists()) {
            return self::query()
                ->active()
                ->ordered()
                ->get(['question', 'answer'])
                ->map(static fn (self $faq): array => [
                    'question' => $faq->question,
                    'answer' => $faq->answer,
                ])
                ->all();
        }

        return array_values(array_map(
            static fn (array $item): array => [
                'question' => (string) ($item['question'] ?? ''),
                'answer' => (string) ($item['answer'] ?? ''),
            ],
            (array) config('packages.faqs', []),
        ));
    }
}
