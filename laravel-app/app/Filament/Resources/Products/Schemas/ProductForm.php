<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Menu Item Name')
                    ->required()
                    ->maxLength(255),

                Select::make('category')
                    ->label('Menu Category')
                    ->options([
                        'main_dishes' => 'Main Dishes',
                        'pastries' => 'Pastries',
                        'cakes' => 'Cakes',
                        'desserts' => 'Desserts',
                        'drinks' => 'Drinks',
                        'others' => 'Others',
                    ])
                    ->required(),

                Textarea::make('description')
                    ->label('Menu Description')
                    ->rows(3)
                    ->columnSpanFull(),

                TextInput::make('price')
                    ->label('Price')
                    ->numeric()
                    ->prefix('RM')
                    ->minValue(0)
                    ->required(),

                FileUpload::make('image_path')
                    ->label('Menu Image')
                    ->image()
                    ->acceptedFileTypes([
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                    ])
                    ->disk('public')
                    ->directory('menu-items')
                    ->visibility('public')
                    ->maxSize(2048),

                Toggle::make('is_available')
                    ->label('Available')
                    ->default(true),

                Toggle::make('is_published')
                    ->label('Publish on Website')
                    ->default(false),

                TextInput::make('external_url')
                    ->label('External Order Link (Optional)')
                    ->url()
                    ->maxLength(255),
            ]);
    }
}
