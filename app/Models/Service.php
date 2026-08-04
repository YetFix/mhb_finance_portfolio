<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Service extends Model
{
    protected $fillable = [
        'title',
        'icon',
        'features',
    ];

    public function getFeaturesListAttribute(): array
    {
        return array_filter(array_map('trim', explode("\n", (string) $this->features)));
    }
}
