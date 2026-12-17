<?php

namespace App\Filament\Resources\BakingClasses\Pages;

use App\Filament\Resources\BakingClasses\BakingClassResource;
use App\Filament\Resources\BakingClasses\Widgets\BakingClassPageOverview;
use Filament\Resources\Pages\ListRecords;

class ListBakingClasses extends ListRecords
{
    protected static string $resource = BakingClassResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            BakingClassPageOverview::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [];
    }
}
