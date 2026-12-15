<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\QueryException;

/** Occasional pop-up banner on the home page. At most one is switched on at a time (see BannerObserver). */
class Banner extends Model
{
    protected $fillable = [
        'image',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /** The banner to show now, or null. */
    public static function current(): ?self
    {
        try {
            return static::where('is_active', true)->latest('updated_at')->first();
        } catch (QueryException $e) {
            // On the live host, code is uploaded before the migration runs: keep the home page up meanwhile.
            report($e);

            return null;
        }
    }

    /** Changes whenever the banner is edited or re-enabled, so visitors who closed the old one see it again. */
    public function getVersionAttribute(): string
    {
        return $this->getKey() . '-' . $this->updated_at?->timestamp;
    }
}
