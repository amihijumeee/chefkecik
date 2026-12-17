<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use Filament\Widgets\ChartWidget;

class ChefKecikBookingsChart extends ChartWidget
{
    protected ?string $heading = 'Bookings Overview';

    protected static ?int $sort = 3;

    protected int | string | array $columnSpan = 1;

    protected ?string $maxHeight = '300px';

    protected ?string $pollingInterval = null;

    protected function getData(): array
    {
        $bookings = Booking::query()
            ->where('created_at', '>=', today()->subDays(13))
            ->get(['created_at'])
            ->groupBy(function ($booking) {
                return $booking->created_at->format('Y-m-d');
            })
            ->map(function ($items) {
                return $items->count();
            });

        $labels = [];
        $counts = [];

        for ($i = 13; $i >= 0; $i--) {
            $date = today()->subDays($i);

            $labels[] = $date->format('d M');

            $counts[] = $bookings->get(
                $date->format('Y-m-d'),
                0
            );
        }

        return [
            'datasets' => [
                [
                    'label' => 'Bookings Received',
                    'data' => $counts,

                    'borderColor' => '#E8D3B8',

                    'backgroundColor' =>
                        'rgba(232, 211, 184, 0.14)',

                    'fill' => true,
                    'tension' => 0.4,

                    'pointRadius' => 4,
                    'pointBackgroundColor' => '#E8D3B8',
                ],
            ],

            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getOptions(): array
    {
        return [
            'responsive' => true,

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
                        'color' => 'rgba(255,255,255,0.07)',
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
