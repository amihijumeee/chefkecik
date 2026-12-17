<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\BakingClass;
use Filament\Widgets\Widget;

class ChefKecikHighlights extends Widget
{
    protected string $view = 'chef-kecik-highlights';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        return [
            'recentBookings' => Booking::query()
                ->latest()
                ->limit(5)
                ->get(),

            'upcomingClasses' => BakingClass::query()
                ->where('is_published', true)
                ->whereDate('class_date', '>=', today())
                ->orderBy('class_date')
                ->limit(4)
                ->get(),
        ];
    }
}
