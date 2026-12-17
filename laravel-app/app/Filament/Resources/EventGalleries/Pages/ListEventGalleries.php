<?php

namespace App\Filament\Resources\EventGalleries\Pages;

use App\Filament\Resources\EventGalleries\EventGalleryResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEventGalleries extends ListRecords
{
    protected static string $resource = EventGalleryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            \App\Filament\Resources\EventGalleries\Widgets\EventGalleryPageOverview::class,
        ];
    }
}
