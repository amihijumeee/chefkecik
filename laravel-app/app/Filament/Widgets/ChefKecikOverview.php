<?php

namespace App\Filament\Widgets;

use App\Models\Booking;
use App\Models\BakingClass;
use App\Models\Recipe;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ChefKecikOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected int | string | array $columnSpan = 'full';

    protected function getStats(): array
    {
        return [
            Stat::make(
                'Pending Bookings',
                Booking::where('status', 'pending')->count()
            )
                ->description('Waiting for confirmation')
                ->descriptionIcon('heroicon-m-clock')
                ->color('primary')
                ->extraAttributes([
                    'class' => 'ck-stat-navy',
                ]),

            Stat::make(
                'Confirmed Bookings',
                Booking::where('status', 'confirmed')->count()
            )
                ->description('Confirmed customer requests')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('primary')
                ->extraAttributes([
                    'class' => 'ck-stat-cream',
                ]),

            Stat::make(
                'Baking Classes',
                BakingClass::where('is_published', true)->count()
            )
                ->description('Published baking classes')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('primary')
                ->extraAttributes([
                    'class' => 'ck-stat-navy',
                ]),

            Stat::make(
                'Published Recipes',
                Recipe::where('is_published', true)->count()
            )
                ->description('Recipes on the website')
                ->descriptionIcon('heroicon-m-book-open')
                ->color('primary')
                ->extraAttributes([
                    'class' => 'ck-stat-white',
                ]),
        ];
    }
}
