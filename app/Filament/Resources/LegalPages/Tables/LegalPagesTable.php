<?php

namespace App\Filament\Resources\LegalPages\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class LegalPagesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                TextColumn::make('slug')
                    ->searchable()
                    ->copyable()
                    ->copyMessage(__('Slug copied'))
                    ->toggleable(isToggledHiddenByDefault: true),
                ToggleColumn::make('published')
                    ->label(__('Published'))
                    ->disabled(fn () => ! hexa()->can('legal.update')),
                TextColumn::make('nav_order')
                    ->label(__('Order'))
                    ->numeric()
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->since()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('nav_order')
            ->recordActions([
                EditAction::make()
                    ->visible(fn () => hexa()->can('legal.update')),
                DeleteAction::make()
                    ->visible(fn () => hexa()->can('legal.delete')),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn () => hexa()->can('legal.delete')),
                ]),
            ]);
    }
}
