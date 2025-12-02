<?php

namespace App\Filament\Widgets;

use App\Services\Analytics\TopPagesService;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class TopPagesWidget extends BaseWidget
{
    public ?string $range = '7d';

    protected static ?string $heading = 'Top Pages (Unique Visitors)';

    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = [
        'md' => 1,
        'xl' => 1,
    ];

    public function table(Table $table): Table
    {
        return $table
            // Provide our own array records from the service
            ->records(fn () => app(TopPagesService::class)->topPages($this->range, 5))

            // No pagination (top 5 only)
            ->paginated(false)

            // Columns that read from array records
            ->columns([
                TextColumn::make('path')
                    ->label('Page')
                    ->state(fn ($record) => is_array($record) ? ($record['path'] ?? '/') : ($record->path ?? '/'))
                    ->formatStateUsing(fn ($state) => $state ?: '/')
                    ->limit(60)
                    ->tooltip(fn ($record) => is_array($record) ? ($record['path'] ?? null) : ($record->path ?? null)),

                TextColumn::make('unique_visitors')
                    ->label('Unique Visitors')
                    ->state(fn ($record) => is_array($record) ? ($record['unique_visitors'] ?? 0) : ($record->unique_visitors ?? 0))
                    ->numeric(),
            ])

            // Range picker in header (v4 uses ->schema())
            ->headerActions([
                Action::make('range')
                    ->label('Range')
                    ->schema([
                        Select::make('range')
                            ->options([
                                '24h' => 'Last 24 hours',
                                '7d' => 'Last 7 days',
                                '14d' => 'Last 14 days',
                                '30d' => 'Last 30 days',
                                '3m' => 'Last 3 months',
                                '1y' => 'Last year',
                                'all' => 'All time',
                            ])
                            ->default($this->range)
                            ->live(),
                    ])
                    ->action(function (array $data): void {
                        $this->range = $data['range'] ?? '7d';
                    })
                    ->color('gray'),
            ]);
    }

    /**
     * Stable key for non-Eloquent (array) records.
     * Must be public in v4 and accept mixed.
     */
    public function getTableRecordKey(mixed $record): string
    {
        $path = is_array($record)
            ? ($record['path'] ?? '')
            : (is_object($record) ? ($record->path ?? '') : '');

        return 'path:'.md5((string) $path);
    }
}
