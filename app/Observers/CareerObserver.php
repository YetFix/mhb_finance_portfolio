<?php

namespace App\Observers;
use App\Models\Career;
use Illuminate\Support\Facades\Storage;

class CareerObserver
{
    public function saved(Career $career): void
    {
        $originalCircular = $career->getOriginal('circular');
        if ($originalCircular && $originalCircular !== $career->circular) {
            Storage::disk('public')->delete($originalCircular);
        }
    }

    public function deleted(Career $career): void
    {
        if (! is_null($career->circular)) {
            Storage::disk('public')->delete($career->circular);
        }
    }
}
