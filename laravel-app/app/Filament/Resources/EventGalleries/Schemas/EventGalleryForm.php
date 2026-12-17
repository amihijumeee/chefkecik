<?php

namespace App\Filament\Resources\EventGalleries\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class EventGalleryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('title')
                    ->label('Event Title')
                    ->required()
                    ->maxLength(255),

                Select::make('event_type')
                    ->label('Event Type')
                    ->options([
                        'birthday' => 'Birthday Party',
                        'private_event' => 'Private Event',
                        'workshop' => 'Workshop',
                        'corporate' => 'Corporate Event',
                        'gathering' => 'Family Gathering',
                        'others' => 'Others',
                    ])
                    ->required(),

                DatePicker::make('event_date')
                    ->label('Event Date'),

                Textarea::make('description')
                    ->label('Event Description')
                    ->rows(4)
                    ->columnSpanFull(),

                FileUpload::make('images')
                    ->label('Event Photos')
                    ->helperText(
                        'Upload up to 10 pictures for this event.'
                    )
                    ->image()
                    ->multiple()
                    ->reorderable()
                    ->maxFiles(10)
                    ->acceptedFileTypes([
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                    ])
                    ->disk('public')
                    ->directory('event-gallery')
                    ->visibility('public')
                    ->maxSize(2048)
                    ->columnSpanFull(),

                Toggle::make('is_published')
                    ->label('Publish on Website')
                    ->default(false),

            ]);
    }
}
