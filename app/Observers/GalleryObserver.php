<?php

namespace App\Observers;
use App\Models\Gallery;
use Illuminate\Support\Facades\Storage;

class GalleryObserver
{
    public function saved(Gallery $gallery): void
    {
        $originalImage = $gallery->getOriginal('image');
        if ($originalImage && $originalImage !== $gallery->image) {
             Storage::disk('public')->delete($originalImage);
        }
    }

    public function deleted(Gallery $gallery): void
    {
        if (! is_null($gallery->image)) {
            Storage::disk('public')->delete($gallery->image);
        }
    }
}
