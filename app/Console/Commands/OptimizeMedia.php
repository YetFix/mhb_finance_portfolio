<?php

namespace App\Console\Commands;

use App\Models\About;
use App\Models\Career;
use App\Models\Gallery;
use App\Models\Library;
use App\Models\News;
use App\Models\Office;
use App\Models\Team;
use App\Support\MediaOptimizer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * One-off clean-up for files uploaded before upload optimisation existed.
 * New uploads are already optimised by the admin forms (FileUpload ->optimizedImage() / ->optimizedPdf()).
 *
 *   php artisan media:optimize --dry-run   # report only
 *   php artisan media:optimize             # convert, update the database, delete the old files
 */
class OptimizeMedia extends Command
{
    protected $signature = 'media:optimize {--dry-run : Show what would change without touching anything}';

    protected $description = 'Resize and compress images (to WebP) and PDFs already uploaded through the admin';

    /** model => [column => [maxWidth, maxHeight] for images, or 'pdf'] — same limits as the admin forms. */
    private const TARGETS = [
        About::class => ['feature_image' => [1400, 1400], 'side_image' => [1400, 1400]],
        Gallery::class => ['image' => [1600, 1600]],
        News::class => ['image' => [1600, 1600]],
        Team::class => ['image' => [800, 1000]],
        Office::class => ['image' => [1200, 1200]],
        Career::class => ['circular' => 'pdf'],
        Library::class => ['file' => 'pdf'],
    ];

    public function handle(): int
    {
        $disk = Storage::disk('public');
        $dry = (bool) $this->option('dry-run');
        $saved = 0;
        $rows = [];

        if (! MediaOptimizer::ghostscript()) {
            $this->warn('Ghostscript (gs) not found: PDFs will be left as they are.');
        }

        foreach (self::TARGETS as $model => $columns) {
            foreach ($model::query()->get() as $record) {
                foreach ($columns as $column => $limits) {
                    $path = $record->{$column};
                    if (! $path || ! $disk->exists($path)) {
                        continue;
                    }

                    $source = $disk->path($path);
                    $before = filesize($source);

                    if ($limits === 'pdf') {
                        $bytes = MediaOptimizer::compressPdfFile($source);
                        $extension = 'pdf';
                    } else {
                        $result = MediaOptimizer::optimiseImageFile($source, $limits[0], $limits[1]);
                        [$bytes, $extension] = $result ?? [null, null];
                    }

                    // Only worth it if at least 10% smaller.
                    if ($bytes === null || strlen($bytes) >= $before * 0.9) {
                        continue;
                    }

                    $after = strlen($bytes);
                    $rows[] = [class_basename($model) . " #{$record->getKey()}", $path, $this->kb($before), $this->kb($after)];
                    $saved += $before - $after;

                    if ($dry) {
                        continue;
                    }

                    $newPath = trim(dirname($path), './') . '/' . Str::random(40) . '.' . $extension;
                    $newPath = ltrim($newPath, '/');
                    $disk->put($newPath, $bytes, 'public');
                    $record->forceFill([$column => $newPath])->saveQuietly(); // quietly: observers would delete files we manage here
                    $disk->delete($path);
                }
            }
        }

        if ($rows === []) {
            $this->info('Nothing to optimise: all uploaded files are already small.');

            return self::SUCCESS;
        }

        $this->table(['Record', 'File', 'Before', 'After'], $rows);
        $this->info(($dry ? 'Would save ' : 'Saved ') . $this->kb($saved) . ' across ' . count($rows) . ' file(s).');

        return self::SUCCESS;
    }

    private function kb(int $bytes): string
    {
        return number_format($bytes / 1024, 0) . ' KB';
    }
}
