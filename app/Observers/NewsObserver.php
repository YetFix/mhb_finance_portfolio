<?php

namespace App\Observers;
use App\Models\News;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class NewsObserver
{
    public function saved(News $news): void
    {
        Cache::forget('sitemap.xml');
        $originalImage = $news->getOriginal('image');
        if ($originalImage && $originalImage !== $news->image) {
            Storage::disk('public')->delete($originalImage);
        }
    }
 
    public function deleted(News $news): void
    {
        Cache::forget('sitemap.xml');
        if (! is_null($news->image)) {
            Storage::disk('public')->delete($news->image);
        }
    }
}
