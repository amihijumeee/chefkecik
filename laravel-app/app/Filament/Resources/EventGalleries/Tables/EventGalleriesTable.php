<?php

namespace App\Filament\Resources\EventGalleries\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EventGalleriesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([

                TextColumn::make('title')
                    ->label('Event Title')
                    ->searchable(),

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
                    ->badge(),

                TextColumn::make('event_date')
                    ->label('Event Date')
                    ->date('d M Y')
                    ->sortable(),

                ImageColumn::make('images')
                    ->label('Event Photos')
                    ->disk('public')
                    ->visibility('public')
                    ->stacked()
                    ->limit(3)
                    ->limitedRemainingText(),

                IconColumn::make('is_published')
                    ->label('Published')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
