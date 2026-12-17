<?php

namespace App\Filament\Resources\EventGalleries;

use App\Filament\Resources\EventGalleries\Pages\CreateEventGallery;
use App\Filament\Resources\EventGalleries\Pages\EditEventGallery;
use App\Filament\Resources\EventGalleries\Pages\ListEventGalleries;
use App\Filament\Resources\EventGalleries\Schemas\EventGalleryForm;
use App\Filament\Resources\EventGalleries\Tables\EventGalleriesTable;
use App\Models\EventGallery;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class EventGalleryResource extends Resource
{
    protected static ?string $model = EventGallery::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return EventGalleryForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return EventGalleriesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListEventGalleries::route('/'),
            'create' => CreateEventGallery::route('/create'),
            'edit' => EditEventGallery::route('/{record}/edit'),
        ];
    }
}
