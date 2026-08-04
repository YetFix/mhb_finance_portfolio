<?php

namespace App\Observers;
use App\Models\Service;
use Illuminate\Support\Facades\Storage;

class ServiceObserver
{
    public function saved(Service $service): void
    {
        $originalIcon = $service->getOriginal('icon');
        if ($originalIcon && $originalIcon !== $service->icon) {
             Storage::disk('public')->delete($originalIcon);
        }
    }

    public function deleted(Service $service): void
    {
        if (! is_null($service->icon)) {
            Storage::disk('public')->delete($service->icon);
        }
    }
}
