<?php

namespace App\Observers;
use App\Models\Service;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

class ServiceObserver
{
    public function saved(Service $service): void
    {
        Cache::forget('sitemap.xml');
        $originalIcon = $service->getOriginal('icon');
        if ($originalIcon && $originalIcon !== $service->icon) {
             Storage::disk('public')->delete($originalIcon);
        }
    }

    public function deleted(Service $service): void
    {
        Cache::forget('sitemap.xml');
        if (! is_null($service->icon)) {
            Storage::disk('public')->delete($service->icon);
        }
    }
}
