<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class RegistrationFee extends Model
{
    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'price_idr' => 'integer',
            'price_usd' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('id');
    }

    public function getPriceIdrLabelAttribute(): string
    {
        return 'IDR '.number_format($this->price_idr, 0, ',', '.');
    }

    public function getPriceUsdLabelAttribute(): ?string
    {
        return $this->price_usd ? 'USD '.number_format($this->price_usd, 0, '.', ',') : null;
    }

    /** @return list<string> */
    public function getInclusionListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/', (string) $this->inclusions))));
    }
}
