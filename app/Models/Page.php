<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    /** Slug yang dipakai route bawaan dan tidak boleh dipakai halaman kustom. */
    public const RESERVED_SLUGS = [
        'admin', 'agenda', 'call-for-papers', 'speakers', 'registration',
        'news', 'contact', 'up', 'uploads', 'build', 'storage', 'login',
    ];

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'is_published' => 'boolean',
            'is_system' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }
}
