<?php

namespace App\Filament\Resources\EventGalleries\Widgets;

use App\Models\EventGallery;
use Filament\Widgets\Widget;

class EventGalleryPageOverview extends Widget
{
    protected string $view = 'chef-kecik-event-gallery-manager';

    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        return [
            'totalGalleries' => EventGallery::count(),

            'publishedGalleries' => EventGallery::where(
                'is_published',
                true
            )->count(),

            'draftGalleries' => EventGallery::where(
                'is_published',
                false
            )->count(),

            'totalEventTypes' => EventGallery::whereNotNull('event_type')
                ->distinct()
                ->count('event_type'),
        ];
    }
}
