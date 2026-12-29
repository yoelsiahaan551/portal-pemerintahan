<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class NewsArticle extends Model
{
    protected $fillable = [
        'slug',
        'release_number',
        'title',
        'category',
        'summary',
        'body',
        'author_unit',
        'published_at',
        'is_headline',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'date',
            'is_headline' => 'boolean',
        ];
    }

    public function scopeLatestOfficial(Builder $query): Builder
    {
        return $query->orderByDesc('is_headline')->orderByDesc('published_at');
    }
}
