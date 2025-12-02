<?php

namespace App\Filament\Resources\VisitorSessions\Tables;

use App\Filament\Resources\VisitorSessions\VisitorSessionResource;
use App\Models\VisitorSession;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;

class VisitorSessionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('Session ID')
                    ->copyable()
                    ->searchable(),

                TextColumn::make('ip_address')
                    ->label('IP')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('first_seen_at')
                    ->dateTime()
                    ->label('First seen')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('last_seen_at')
                    ->dateTime()
                    ->label('Last seen')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('session_duration')
                    ->label('Duration')
                    ->state(function (VisitorSession $record): string {
                        $first = $record->first_seen_at ? Carbon::parse($record->first_seen_at) : null;
                        $last = $record->last_seen_at ? Carbon::parse($record->last_seen_at) : null;

                        if (! $first || ! $last) {
                            return '—';
                        }

                        $secs = $first->diffInSeconds($last);

                        return self::humanSeconds($secs);
                    })
                    ->badge()
                    ->color('gray'),
            ])
            ->defaultSort('last_seen_at', 'desc')
            ->recordActions([
                ViewAction::make()
                    ->url(fn (VisitorSession $record) => VisitorSessionResource::getUrl('view', ['record' => $record]))
                    ->visible(fn () => hexa()->can('visitor-session.view')),
            ])
            ->headerActions([])
            ->toolbarActions([])
            ->filters([]);
    }

    private static function humanSeconds(int $seconds): string
    {
        $seconds = max(0, $seconds);

        if ($seconds < 60) {
            return "{$seconds}s";
        }
        $minutes = intdiv($seconds, 60);
        $rem = $seconds % 60;
        if ($minutes < 60) {
            return $rem ? "{$minutes}m {$rem}s" : "{$minutes}m";
        }
        $hours = intdiv($minutes, 60);
        $minRem = $minutes % 60;

        return $minRem ? "{$hours}h {$minRem}m" : "{$hours}h";
    }
}
