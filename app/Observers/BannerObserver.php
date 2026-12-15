<?php

namespace App\Observers;

use App\Models\Banner;
use Illuminate\Support\Facades\Storage;

class BannerObserver
{
    public function saved(Banner $banner): void
    {
        // Only one pop-up at a time: switching one on switches the others off.
        if ($banner->is_active) {
            Banner::whereKeyNot($banner->getKey())->where('is_active', true)->update(['is_active' => false]);
        }

        $originalImage = $banner->getOriginal('image');
        if ($originalImage && $originalImage !== $banner->image) {
            Storage::disk('public')->delete($originalImage);
        }
    }

    public function deleted(Banner $banner): void
    {
        if (! is_null($banner->image)) {
            Storage::disk('public')->delete($banner->image);
        }
    }
}
