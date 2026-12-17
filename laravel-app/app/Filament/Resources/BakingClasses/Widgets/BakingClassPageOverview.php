<?php

namespace App\Filament\Resources\BakingClasses\Widgets;

use App\Models\BakingClass;
use Filament\Widgets\Widget;

class BakingClassPageOverview extends Widget
{
    protected string $view = 'chef-kecik-baking-class-manager';

    protected int | string | array $columnSpan = 'full';

    protected static ?bool $isLazyLoaded = false;

    protected function getViewData(): array
    {
        return [
            'totalClasses' => BakingClass::query()
                ->count(),

            'publishedClasses' => BakingClass::query()
                ->where('is_published', true)
                ->count(),

            'upcomingClasses' => BakingClass::query()
                ->where('is_published', true)
                ->whereBetween('class_date', [
                    today()->toDateString(),
                    today()->addDays(30)->toDateString(),
                ])
                ->count(),

            'remainingSlots' => (int) BakingClass::query()
                ->where('is_published', true)
                ->whereDate('class_date', '>=', today())
                ->sum('available_slots'),
        ];
    }
}
