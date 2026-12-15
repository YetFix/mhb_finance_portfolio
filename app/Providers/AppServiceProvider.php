<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use App\Models\Office;
use App\Models\Team;
use App\Models\News;
use App\Models\Gallery;
use App\Models\Service;
use App\Models\About;
use App\Models\Career;
use App\Models\Library;
use App\Models\Banner;
use App\Observers\OfficeObserver;
use App\Observers\TeamObserver;
use App\Observers\NewsObserver;
use App\Observers\GalleryObserver;
use App\Observers\ServiceObserver;
use App\Observers\AboutObserver;
use App\Observers\CareerObserver;
use App\Observers\LibraryObserver;
use App\Observers\BannerObserver;

use App\Support\MediaOptimizer;
use Filament\Forms\Components\BaseFileUpload;
use Filament\Forms\Components\FileUpload;
use Illuminate\Support\ServiceProvider;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Office::observe(OfficeObserver::class);
        Team::observe(TeamObserver::class);
        News::observe(NewsObserver::class);
        Gallery::observe(GalleryObserver::class);
        Service::observe(ServiceObserver::class);
        About::observe(AboutObserver::class);
        Career::observe(CareerObserver::class);
        Library::observe(LibraryObserver::class);
        Banner::observe(BannerObserver::class);

        // Admin uploads: ->optimizedImage(maxWidth, maxHeight) / ->optimizedPdf() shrink files before storing.
        FileUpload::macro('optimizedImage', function (int $maxWidth = 1600, ?int $maxHeight = null) {
            /** @var FileUpload $this */
            return $this
                ->image()
                ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                // 1) In the browser: scale big photos down before upload (fast uploads, stays under PHP's upload limit).
                ->imageResizeMode('contain')
                ->imageResizeTargetWidth((string) $maxWidth)
                ->imageResizeTargetHeight((string) ($maxHeight ?? $maxWidth))
                ->imageResizeUpscale(false)
                ->maxSize(10240)
                // 2) On the server: fix orientation, strip metadata, re-encode as WebP.
                ->saveUploadedFileUsing(fn (BaseFileUpload $component, TemporaryUploadedFile $file) => MediaOptimizer::storeImage(
                    $file, $component->getDiskName(), $component->getDirectory(), $maxWidth, $maxHeight
                ));
        });
        FileUpload::macro('optimizedPdf', function () {
            $limitKb = MediaOptimizer::uploadLimitKb();
            $limit = $limitKb >= 1024 ? round($limitKb / 1024, 1) . ' MB' : $limitKb . ' KB';

            /** @var FileUpload $this */
            return $this
                ->acceptedFileTypes(['application/pdf'])
                ->maxSize($limitKb)
                ->helperText('PDF only, up to ' . str_replace('.0 ', ' ', $limit) . '. Compressed automatically.')
                ->saveUploadedFileUsing(fn (BaseFileUpload $component, TemporaryUploadedFile $file) => MediaOptimizer::storePdf(
                    $file, $component->getDiskName(), $component->getDirectory()
                ));
        });

        // Header dropdown and footer list the services; query once per request.
        View::composer(
            ['frontend.layouts.partials.header', 'frontend.layouts.partials.footer'],
            fn ($view) => $view->with('navServices', once(fn () => Service::ordered()->get(['id', 'title', 'slug'])))
        );
    }


}
