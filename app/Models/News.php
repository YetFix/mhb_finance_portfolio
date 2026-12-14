<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use App\Support\Lang;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasSlug;

    protected static string $slugFallback = 'post';

    protected $fillable = [
        'title',
        'slug',
        'description',
        'category',
        'image',
    ];

    /** "bn" for Bangla posts, "en" otherwise: used for the lang attribute and og:locale. */
    public function getLangAttribute(): string
    {
        return Lang::detect($this->title . ' ' . strip_tags((string) $this->description));
    }
}
