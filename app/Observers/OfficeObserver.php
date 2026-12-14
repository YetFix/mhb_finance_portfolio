<?php

namespace App\Observers;
use App\Models\Office;
use Illuminate\Support\Facades\Storage;

class OfficeObserver
{
    public function saved(Office $office): void
    {
        $originalImage = $office->getOriginal('image');
        if ($originalImage && $originalImage !== $office->image) {
            Storage::disk('public')->delete($originalImage);
        }
    }
 
    public function deleted(Office $office): void
    {
        if (! is_null($office->image)) {
            Storage::disk('public')->delete($office->image);
        }
    }
}
