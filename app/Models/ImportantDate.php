<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ImportantDate extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'date' => 'date',
            'end_date' => 'date',
            'is_highlight' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeChronological(Builder $query): Builder
    {
        return $query->orderBy('date')->orderBy('sort_order')->orderBy('id');
    }

    public function getDateLabelAttribute(): string
    {
        return format_date_range($this->date, $this->end_date);
    }
}
