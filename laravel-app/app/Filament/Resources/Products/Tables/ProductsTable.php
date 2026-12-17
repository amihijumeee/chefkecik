<?php

namespace App\Filament\Resources\Products\Tables;

use App\Models\Product;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;

use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;

use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;

use Filament\Tables\Table;

use Illuminate\Support\Str;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table

            ->columns([

                // PRODUCT PHOTO
                ImageColumn::make('image_path')
                    ->label('Photo')
                    ->disk('public')
                    ->visibility('public')
                    ->imageWidth(86)
                    ->imageHeight(64),

                // PRODUCT NAME AND DESCRIPTION
                TextColumn::make('name')
                    ->label('Menu Item')
                    ->description(
                        fn (Product $record): ?string =>
                            filled($record->description)
                                ? Str::limit(
                                    strip_tags($record->description),
                                    55
                                )
                                : null
                    )
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                // PRODUCT CATEGORY
                TextColumn::make('category')
                    ->label('Category')
                    ->formatStateUsing(
                        fn ($state): string =>
                            ucwords(
                                str_replace('_', ' ', (string) $state)
                            )
                    )
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable(),

                // PRICE IN MALAYSIAN RINGGIT
                TextColumn::make('price')
                    ->label('Price (RM)')
                    ->formatStateUsing(
                        fn ($state): string =>
                            'RM ' . number_format(
                                (float) $state,
                                2
                            )
                    )
                    ->sortable()
                    ->weight('bold'),

                // PRODUCT AVAILABILITY
                TextColumn::make('is_available')
                    ->label('Availability')
                    ->badge()
                    ->formatStateUsing(
                        fn ($state): string =>
                            (bool) $state
                                ? 'Available'
                                : 'Unavailable'
                    )
                    ->color(
                        fn ($state): string =>
                            (bool) $state
                                ? 'success'
                                : 'danger'
                    )
                    ->sortable(),

                // PUBLISHING STATUS
                TextColumn::make('is_published')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(
                        fn ($state): string =>
                            (bool) $state
                                ? 'Published'
                                : 'Draft'
                    )
                    ->color(
                        fn ($state): string =>
                            (bool) $state
                                ? 'success'
                                : 'gray'
                    )
                    ->sortable(),

                // EXTERNAL SHOP LINK
                TextColumn::make('external_url')
                    ->label('External Link')
                    ->searchable()
                    ->limit(35)
                    ->placeholder('No link')
                    ->toggleable(
                        isToggledHiddenByDefault: true
                    ),

                // CREATED DATE
                TextColumn::make('created_at')
                    ->label('Created')
                    ->dateTime('d M Y, g:i A')
                    ->sortable()
                    ->toggleable(
                        isToggledHiddenByDefault: true
                    ),

                // UPDATED DATE
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->dateTime('d M Y, g:i A')
                    ->sortable()
                    ->toggleable(
                        isToggledHiddenByDefault: true
                    ),

            ])

            // SEARCH FILTERS
            ->filters([

                SelectFilter::make('category')
                    ->label('Product Category')
                    ->options([
                        'main_dishes' => 'Main Dishes',
                        'pastries' => 'Pastries',
                        'cakes' => 'Cakes',
                        'desserts' => 'Desserts',
                        'drinks' => 'Drinks',
                        'others' => 'Others',
                    ]),

                TernaryFilter::make('is_available')
                    ->label('Availability')
                    ->placeholder('All Products')
                    ->trueLabel('Available')
                    ->falseLabel('Unavailable'),

                TernaryFilter::make('is_published')
                    ->label('Publishing Status')
                    ->placeholder('All Products')
                    ->trueLabel('Published')
                    ->falseLabel('Draft'),

            ])

            // SHOW NEWEST PRODUCTS FIRST
            ->defaultSort('created_at', 'desc')

            // EDIT PRODUCT
            ->recordActions([
                EditAction::make()
                    ->label('Edit')
                    ->icon('heroicon-m-pencil-square'),
            ])

            // EXISTING BULK ACTIONS
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
