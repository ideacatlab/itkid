<?php

namespace App\Filament\Resources\TrackingCodes\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TrackingCodesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label(__('Title'))
                    ->searchable()
                    ->sortable()
                    ->wrap(),
                TextColumn::make('position')
                    ->label(__('Position'))
                    ->badge()
                    ->formatStateUsing(function ($state) {
                        if ($state instanceof \BackedEnum) {
                            return method_exists($state, 'label') ? $state->label() : (string) $state->value;
                        }

                        return (string) ($state ?? '');
                    })
                    ->color(function ($state) {
                        $val = $state instanceof \BackedEnum ? $state->value : (string) ($state ?? '');

                        return match ($val) {
                            'header' => 'info',
                            'footer' => 'success',
                            default => 'gray',
                        };
                    })
                    ->sortable(),
                TextColumn::make('status')
                    ->label(__('Status'))
                    ->badge()
                    ->formatStateUsing(function ($state) {
                        if ($state instanceof \BackedEnum) {
                            return method_exists($state, 'label') ? $state->label() : (string) $state->value;
                        }

                        return (string) ($state ?? '');
                    })
                    ->color(function ($state) {
                        $val = strtolower($state instanceof \BackedEnum ? (string) $state->value : (string) ($state ?? ''));

                        return match ($val) {
                            'active' => 'success',
                            'inactive' => 'gray',
                            default => 'gray',
                        };
                    })
                    ->sortable(),
                TextColumn::make('updated_at')
                    ->label(__('Updated'))
                    ->dateTime()
                    ->since()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label(__('Created'))
                    ->dateTime()
                    ->since()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('id', 'desc')
            ->recordActions([
                EditAction::make()
                    ->visible(fn () => hexa()->can('tracking.update')),
                DeleteAction::make()
                    ->visible(fn () => hexa()->can('tracking.delete')),
            ])
            ->bulkActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn () => hexa()->can('tracking.delete')),
                ]),
            ]);
    }
}
