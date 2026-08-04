<?php

namespace App\Providers;
use App\Models\Slider;
use App\Models\Office;
use App\Models\Team;
use App\Models\News;
use App\Models\Gallery;
use App\Models\Service;
use App\Models\About;
use App\Models\Career;
use App\Models\Library;
use App\Observers\SliderObserver;
use App\Observers\OfficeServer;
use App\Observers\TeamObserver;
use App\Observers\NewsObserver;
use App\Observers\GalleryObserver;
use App\Observers\ServiceObserver;
use App\Observers\AboutObserver;
use App\Observers\CareerObserver;
use App\Observers\LibraryObserver;

use Illuminate\Support\ServiceProvider;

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
        Slider::observe(SliderObserver::class);
        Office::observe(OfficeServer::class);
        Team::observe(TeamObserver::class);
        News::observe(NewsObserver::class);
        Gallery::observe(GalleryObserver::class);
        Service::observe(ServiceObserver::class);
        About::observe(AboutObserver::class);
        Career::observe(CareerObserver::class);
        Library::observe(LibraryObserver::class);
    }


}
