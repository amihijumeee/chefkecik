<?php

namespace App\Filament\Widgets;

use App\Models\BakingClass;
use Filament\Widgets\ChartWidget;

class ChefKecikClassSlotsChart extends ChartWidget
{
    protected ?string $heading = 'Available Class Slots';

    protected static ?int $sort = 4;

    protected int | string | array $columnSpan = 1;

    protected ?string $maxHeight = '300px';

    protected ?string $pollingInterval = null;

    protected function getData(): array
    {
        $classes = BakingClass::query()
            ->where('is_published', true)
            ->whereNotNull('class_date')
            ->whereDate('class_date', '>=', today())
            ->orderBy('class_date')
            ->limit(8)
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Available Slots',

                    'data' => $classes
                        ->pluck('available_slots')
                        ->map(fn ($slots) => (int) $slots)
                        ->all(),

                    'backgroundColor' => '#E8D3B8',

                    'borderRadius' => 8,

                    'maxBarThickness' => 65,
                ],
            ],

            'labels' => $classes
                ->map(fn ($class) => $class->title)
                ->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => [
                    'display' => false,
                ],
            ],

            'scales' => [
                'y' => [
                    'beginAtZero' => true,

                    'ticks' => [
                        'precision' => 0,
                        'color' => '#C5CDDA',
                    ],

                    'grid' => [
                        'color' => 'rgba(255,255,255,0.06)',
                    ],
                ],

                'x' => [
                    'ticks' => [
                        'color' => '#C5CDDA',
                    ],

                    'grid' => [
                        'display' => false,
                    ],
                ],
            ],
        ];
    }
}
