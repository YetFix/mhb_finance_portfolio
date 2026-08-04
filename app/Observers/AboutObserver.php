<?php

namespace App\Observers;
use App\Models\About;
use Illuminate\Support\Facades\Storage;

class AboutObserver
{
    public function saved(About $about): void
    {
        if ($about->getOriginal('feature_image') && $about->getOriginal('feature_image') !== $about->feature_image) {
            Storage::disk('public')->delete($about->getOriginal('feature_image'));
        }
        if ($about->getOriginal('side_image') && $about->getOriginal('side_image') !== $about->side_image) {
            Storage::disk('public')->delete($about->getOriginal('side_image'));
        }
    }

    public function deleted(About $about): void
    {
        if (! is_null($about->feature_image)) {
            Storage::disk('public')->delete($about->feature_image);
        }
        if (! is_null($about->side_image)) {
            Storage::disk('public')->delete($about->side_image);
        }
    }
}
