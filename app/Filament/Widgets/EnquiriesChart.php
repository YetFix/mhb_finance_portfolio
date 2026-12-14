<?php

namespace App\Filament\Widgets;

use App\Models\Message;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class EnquiriesChart extends ChartWidget
{
    protected static ?string $heading = 'Enquiries per month';

    protected static ?string $description = 'Contact-form messages over the last 6 months';

    protected static ?int $sort = 2;

    protected static bool $isLazy = false;

    protected static ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $months = collect(range(5, 0))->map(fn (int $ago) => Carbon::now()->startOfMonth()->subMonths($ago));

        return [
            'datasets' => [[
                'label' => 'Enquiries',
                'data' => $months->map(fn (Carbon $m) => Message::whereBetween('created_at', [$m, $m->copy()->endOfMonth()])->count())->all(),
                'backgroundColor' => 'rgba(185, 248, 177, 0.9)',
                'borderColor' => '#00252C',
                'borderWidth' => 1,
                'borderRadius' => 8,
            ]],
            'labels' => $months->map(fn (Carbon $m) => $m->format('M Y'))->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['display' => false]],
            'scales' => ['y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0]]],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
