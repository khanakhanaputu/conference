<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class AgendaItem extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'day' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeChronological(Builder $query): Builder
    {
        return $query->orderBy('day')->orderBy('start_time')->orderBy('sort_order')->orderBy('id');
    }

    public function getTimeLabelAttribute(): string
    {
        $fmt = fn (?string $t) => $t ? Carbon::createFromFormat('H:i', substr($t, 0, 5))->format('h:i A') : null;

        return implode(' – ', array_filter([$fmt($this->start_time), $fmt($this->end_time)]));
    }
}
