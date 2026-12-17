<?php

namespace App\Filament\Resources\BakingClasses\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class BakingClassForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),

                Textarea::make('description')
                    ->columnSpanFull(),

                TextInput::make('price')
                    ->label('Price')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->default(0.0)
                    ->prefix('RM'),

                DatePicker::make('class_date'),

                TextInput::make('available_slots')
                    ->required()
                    ->numeric()
                    ->default(0),

                FileUpload::make('image_path')
                    ->label('Class Image')
                    ->image()
                    ->disk('public')
                    ->directory('baking-classes')
                    ->visibility('public')
                    ->maxSize(2048),

                Toggle::make('is_published')
                    ->required(),
            ]);
    }
}
