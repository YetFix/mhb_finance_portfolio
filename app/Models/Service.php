<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    use HasSlug;

    protected static string $slugFallback = 'service';

    protected $fillable = [
        'title',
        'slug',
        'tagline',
        'features',
        'focus',
        'position',
    ];

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('position')->orderBy('id');
    }

    public function getFeaturesListAttribute(): array
    {
        return array_values(array_filter(array_map('trim', explode("\n", (string) $this->features))));
    }
}
