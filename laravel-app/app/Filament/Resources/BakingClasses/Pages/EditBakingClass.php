<?php

namespace App\Filament\Resources\BakingClasses\Pages;

use App\Filament\Resources\BakingClasses\BakingClassResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditBakingClass extends EditRecord
{
    protected static string $resource = BakingClassResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
