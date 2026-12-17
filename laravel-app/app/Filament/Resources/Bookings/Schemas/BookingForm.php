<?php

namespace App\Filament\Resources\Bookings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Schema;

class BookingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([

                TextInput::make('customer_name')
                    ->label('Customer Name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('customer_email')
                    ->label('Email Address')
                    ->email()
                    ->required(),

                TextInput::make('customer_phone')
                    ->label('Phone Number')
                    ->tel()
                    ->required(),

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
                    ->label('Event Date')
                    ->required(),

                TimePicker::make('event_time')
                    ->label('Preferred Event Time')
                    ->seconds(false)
                    ->required(),

                TextInput::make('number_of_guests')
                    ->label('Number of Guests')
                    ->numeric()
                    ->minValue(1)
                    ->required(),

                Textarea::make('message')
                    ->label('Special Requests')
                    ->placeholder(
                        'Enter event details or special requests'
                    )
                    ->rows(4)
                    ->columnSpanFull(),

                FileUpload::make('image_path')
                    ->label('Event Reference Image')
                    ->helperText(
                        'Optional photo showing the preferred event setup or decoration.'
                    )
                    ->image()
                    ->acceptedFileTypes([
                        'image/jpeg',
                        'image/png',
                        'image/webp',
                    ])
                    ->disk('local')
                    ->directory('booking-references')
                    ->visibility('private')
                    ->maxSize(2048),

                Select::make('status')
                    ->label('Booking Status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'declined' => 'Declined',
                        'cancelled' => 'Cancelled',
                    ])
                    ->default('pending')
                    ->required(),

                Textarea::make('admin_notes')
                    ->label('Admin Notes')
                    ->placeholder(
                        'Internal notes for Chef Kecik staff'
                    )
                    ->rows(4)
                    ->columnSpanFull(),

            ]);
    }
}
