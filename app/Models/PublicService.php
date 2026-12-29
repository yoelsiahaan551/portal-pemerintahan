<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class PublicService extends Model
{
    protected $fillable = [
        'slug',
        'code',
        'name',
        'department',
        'category',
        'summary',
        'description',
        'processing_time',
        'fee_info',
        'channel',
        'requirements',
        'steps',
        'is_priority',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'requirements' => 'array',
            'steps' => 'array',
            'is_priority' => 'boolean',
        ];
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('is_priority');
    }
}
