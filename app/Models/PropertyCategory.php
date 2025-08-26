<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class PropertyCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($propertyCategory) {
            if (empty($propertyCategory->slug)) {
                $propertyCategory->slug = \Str::slug($propertyCategory->name);
            }
        });

        static::updating(function ($propertyCategory) {
            if ($propertyCategory->isDirty('name') && empty($propertyCategory->slug)) {
                $propertyCategory->slug = \Str::slug($propertyCategory->name);
            }
        });
    }
}