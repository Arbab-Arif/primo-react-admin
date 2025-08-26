<?php

namespace App\Models;

use App\Enums\Direction;
use App\Traits\FileHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Builder;

class Language extends Model
{
    use FileHelper;
    protected $fillable = [
        'code',
        'name',
        'native_name',
        'flag',
        'direction',
        'is_default',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'direction' => Direction::class,
        'is_default' => 'boolean',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeDefault(Builder $query): Builder
    {
        return $query->where('is_default', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    protected function displayName(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->native_name ?: $this->name,
        );
    }
}
