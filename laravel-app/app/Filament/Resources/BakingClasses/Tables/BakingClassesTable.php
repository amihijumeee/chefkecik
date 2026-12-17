<?php

namespace App\Filament\Resources\BakingClasses\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class BakingClassesTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                ImageColumn::make('image_path')
                    ->label('Photo')
                    ->disk('public')
                    ->visibility('public')
                    ->imageWidth(74)
                    ->imageHeight(58),

                TextColumn::make('title')
                    ->label('Class')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('class_date')
                    ->label('Class Date')
                    ->date('d M Y')
                    ->sortable()
                    ->placeholder('Not scheduled'),

                TextColumn::make('price')
                    ->label('Price')
                    ->formatStateUsing(
                        fn ($state): string =>
                            'RM ' . number_format((float) $state, 2)
                    )
                    ->sortable(),

                TextColumn::make('available_slots')
                    ->label('Available Slots')
                    ->numeric()
                    ->sortable()
                    ->badge()
                    ->color(
                        fn ($state): string =>
                            (int) $state <= 2
                                ? 'warning'
                                : 'success'
                    ),

                TextColumn::make('is_published')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(
                        fn ($state): string =>
                            $state ? 'Published' : 'Draft'
                    )
                    ->color(
                        fn ($state): string =>
                            $state ? 'success' : 'gray'
                    ),

            ])

            ->filters([

                TernaryFilter::make('is_published')
                    ->label('Publication')
                    ->placeholder('All Classes')
                    ->trueLabel('Published')
                    ->falseLabel('Draft'),

                Filter::make('upcoming')
                    ->label('Upcoming Only')
                    ->query(
                        fn (Builder $query): Builder =>
                            $query->whereDate(
                                'class_date',
                                '>=',
                                today()
                            )
                    ),

            ])

            ->defaultSort('class_date')

            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-m-pencil-square'),
            ])

            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
