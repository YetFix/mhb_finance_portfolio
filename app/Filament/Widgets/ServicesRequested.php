<?php

namespace App\Filament\Widgets;

use App\Models\Message;
use Filament\Widgets\ChartWidget;

class ServicesRequested extends ChartWidget
{
    protected static ?string $heading = 'Most requested services';

    protected static ?string $description = 'From all contact-form enquiries';

    protected static ?int $sort = 3;

    protected static bool $isLazy = false;

    protected static ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $counts = Message::query()
            ->selectRaw('service, count(*) as total')
            ->whereNotNull('service')
            ->groupBy('service')
            ->orderByDesc('total')
            ->limit(6)
            ->pluck('total', 'service');

        return [
            'datasets' => [[
                'label' => 'Enquiries',
                'data' => $counts->values()->all(),
                'backgroundColor' => ['#00252C', '#16786C', '#54A680', '#91D089', '#B9F8B1', '#DCFCE1'],
                'borderWidth' => 0,
            ]],
            'labels' => $counts->keys()->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => ['legend' => ['position' => 'right']],
            'scales' => ['x' => ['display' => false], 'y' => ['display' => false]],
            'cutout' => '62%',
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
