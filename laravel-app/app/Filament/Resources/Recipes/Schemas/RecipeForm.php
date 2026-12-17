<?php

namespace App\Filament\Resources\Recipes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class RecipeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->label('Recipe Name')
                    ->required()
                    ->maxLength(255),

                Select::make('category')
                    ->label('Recipe Category')
                    ->options([
                        'cakes' => 'Cakes',
                        'pastries' => 'Pastries',
                        'bread' => 'Bread',
                        'cookies' => 'Cookies',
                        'others' => 'Others',
                    ])
                    ->required(),

                Textarea::make('description')
                    ->label('Recipe Description')
                    ->rows(3)
                    ->columnSpanFull(),

                Textarea::make('ingredients')
                    ->label('Ingredients')
                    ->placeholder('Enter each ingredient on a new line')
                    ->rows(8)
                    ->required()
                    ->columnSpanFull(),

                Textarea::make('instructions')
                    ->label('Preparation Steps')
                    ->placeholder('Enter each step on a new line')
                    ->rows(10)
                    ->required()
                    ->columnSpanFull(),

                FileUpload::make('image_path')
                    ->label('Recipe Image')
                    ->image()
                    ->acceptedFileTypes([
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                    ])
                    ->disk('public')
                    ->directory('recipes')
                    ->visibility('public')
                    ->maxSize(2048),

                Toggle::make('is_published')
                    ->label('Publish Recipe')
                    ->default(false),
            ]);
    }
}
