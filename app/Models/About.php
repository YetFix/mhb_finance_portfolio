<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $fillable = [
        'heading',
        'mission',
        'vision',
        'feature_title',
        'features',
        'feature_image',
        'side_heading',
        'side_image',
    ];

    public function getFeaturesListAttribute(): array
    {
        return array_filter(array_map('trim', explode("\n", (string) $this->features)));
    }
}
