<?php

namespace App\Filament\Resources\BakingClasses;

use App\Filament\Resources\BakingClasses\Pages\CreateBakingClass;
use App\Filament\Resources\BakingClasses\Pages\EditBakingClass;
use App\Filament\Resources\BakingClasses\Pages\ListBakingClasses;
use App\Filament\Resources\BakingClasses\Schemas\BakingClassForm;
use App\Filament\Resources\BakingClasses\Tables\BakingClassesTable;
use App\Models\BakingClass;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BakingClassResource extends Resource
{
    protected static ?string $model = BakingClass::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'title';

    public static function form(Schema $schema): Schema
    {
        return BakingClassForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BakingClassesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getWidgets(): array
    {
    return [
        \App\Filament\Resources\BakingClasses\Widgets\BakingClassPageOverview::class,
    ];
    }


    public static function getPages(): array
    {
        return [
            'index' => ListBakingClasses::route('/'),
            'create' => CreateBakingClass::route('/create'),
            'edit' => EditBakingClass::route('/{record}/edit'),
        ];
    }
}
