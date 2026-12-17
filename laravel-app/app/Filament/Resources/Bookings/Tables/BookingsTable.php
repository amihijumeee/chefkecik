<?php

namespace App\Filament\Resources\Bookings\Tables;

use App\Models\Booking;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class BookingsTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                // CUSTOMER DETAILS
                TextColumn::make('customer_name')
                    ->label('Customer')
                    ->description(
                        fn (Booking $record): ?string =>
                            $record->customer_email
                    )
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                // EVENT TYPE
                TextColumn::make('event_type')
                    ->label('Event Type')
                    ->formatStateUsing(
                        fn ($state): string => match ($state) {
                            'birthday' => 'Birthday Party',
                            'private_event' => 'Private Event',
                            'workshop' => 'Workshop',
                            'corporate' => 'Corporate Event',
                            'gathering' => 'Family Gathering',
                            'others' => 'Others',
                            default => ucwords(
                                str_replace('_', ' ', (string) $state)
                            ),
                        }
                    )
                    ->searchable()
                    ->sortable(),

                // EVENT DATE
                TextColumn::make('event_date')
                    ->label('Event Date')
                    ->date('d M Y')
                    ->sortable()
                    ->placeholder('Not specified'),

                // EVENT TIME
                TextColumn::make('event_time')
                    ->label('Time')
                    ->formatStateUsing(
                        fn ($state): string => $state
                            ? date('g:i A', strtotime((string) $state))
                            : '-'
                    ),

                // NUMBER OF GUESTS
                TextColumn::make('number_of_guests')
                    ->label('Guests')
                    ->numeric()
                    ->sortable()
                    ->placeholder('—'),

                // BOOKING STATUS
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(
                        fn ($state): string =>
                            ucfirst((string) $state)
                    )
                    ->color(
                        fn ($state): string => match ($state) {
                            'pending' => 'warning',
                            'confirmed' => 'success',
                            'declined' => 'danger',
                            'cancelled' => 'gray',
                            default => 'gray',
                        }
                    )
                    ->sortable(),

                // CUSTOMER REFERENCE IMAGE
                ImageColumn::make('image_path')
                    ->label('Reference Image')
                    ->imageWidth(55)
                    ->imageHeight(55),

                // OPTIONAL CONTACT INFORMATION
                TextColumn::make('customer_email')
                    ->label('Email')
                    ->searchable()
                    ->toggleable(
                        isToggledHiddenByDefault: true
                    ),

                TextColumn::make('customer_phone')
                    ->label('Phone')
                    ->searchable()
                    ->toggleable(
                        isToggledHiddenByDefault: true
                    ),

                // BOOKING SUBMISSION DATE
                TextColumn::make('created_at')
                    ->label('Received')
                    ->dateTime('d M Y, g:i A')
                    ->sortable()
                    ->toggleable(
                        isToggledHiddenByDefault: true
                    ),

            ])

            // BOOKING FILTERS
            ->filters([

                SelectFilter::make('status')
                    ->label('Booking Status')
                    ->options([
                        'pending' => 'Pending',
                        'confirmed' => 'Confirmed',
                        'declined' => 'Declined',
                        'cancelled' => 'Cancelled',
                    ]),

                SelectFilter::make('event_type')
                    ->label('Event Type')
                    ->options([
                        'birthday' => 'Birthday Party',
                        'private_event' => 'Private Event',
                        'workshop' => 'Workshop',
                        'corporate' => 'Corporate Event',
                        'gathering' => 'Family Gathering',
                        'others' => 'Others',
                    ]),

            ])

            // NEWEST BOOKINGS FIRST
            ->defaultSort('created_at', 'desc')

            // EDIT BOOKING
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-m-pencil-square'),
            ])

            // BULK ACTIONS
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
