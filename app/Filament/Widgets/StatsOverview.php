<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\CareerResource;
use App\Filament\Resources\MessageResource;
use App\Filament\Resources\NewsResource;
use App\Filament\Resources\SubscribeResource;
use App\Models\Career;
use App\Models\Message;
use App\Models\News;
use App\Models\Subscribe;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected function getStats(): array
    {
        $pending = Message::where('status', 'pending')->count();
        $thisMonth = Message::where('created_at', '>=', now()->startOfMonth())->count();
        $openJobs = CareerResource::openQuery(Career::query())->count();

        return [
            Stat::make('New enquiries', $pending)
                ->description($pending ? 'Waiting for a reply' : 'All caught up')
                ->descriptionIcon($pending ? 'heroicon-m-bell-alert' : 'heroicon-m-check-circle')
                ->color($pending ? 'warning' : 'success')
                ->url(MessageResource::getUrl('index', ['tableFilters[status][value]' => 'pending'])),
            Stat::make('Enquiries this month', $thisMonth)
                ->description(Message::count() . ' received in total')
                ->chart($this->lastWeeks(Message::class))
                ->color('primary')
                ->url(MessageResource::getUrl('index')),
            Stat::make('Subscribers', Subscribe::count())
                ->description('Newsletter sign-ups')
                ->descriptionIcon('heroicon-m-at-symbol')
                ->chart($this->lastWeeks(Subscribe::class))
                ->color('primary')
                ->url(SubscribeResource::getUrl('index')),
            Stat::make('Blog posts', News::count())
                ->description($openJobs . ' open job ' . str('post')->plural($openJobs))
                ->descriptionIcon('heroicon-m-briefcase')
                ->url(NewsResource::getUrl('index')),
        ];
    }

    /** Weekly counts for the last 8 weeks, oldest first, for the sparkline. */
    private function lastWeeks(string $model): array
    {
        return collect(range(7, 0))
            ->map(function (int $weeksAgo) use ($model) {
                $start = Carbon::now()->startOfWeek()->subWeeks($weeksAgo);

                return $model::whereBetween('created_at', [$start, $start->copy()->endOfWeek()])->count();
            })
            ->all();
    }
}
