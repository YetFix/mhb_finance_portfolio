<?php

namespace App\Observers;
use App\Models\Library;
use Illuminate\Support\Facades\Storage;

class LibraryObserver
{
    public function saved(Library $library): void
    {
        $originalFile = $library->getOriginal('file');
        if ($originalFile && $originalFile !== $library->file) {
            Storage::disk('public')->delete($originalFile);
        }
    }

    public function deleted(Library $library): void
    {
        if (! is_null($library->file)) {
            Storage::disk('public')->delete($library->file);
        }
    }
}
