<?php

namespace App\Filament\Widgets;

use App\Models\VisitorSession;
use Carbon\CarbonImmutable;
use Carbon\CarbonPeriod;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class VisitorsOverview extends BaseWidget
{
    public ?string $filter = '7d';

    protected ?string $heading = 'Visitors – Unique Sessions';

    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = [
        'md' => 1,
        'xl' => 1,
    ];

    protected ?string $pollingInterval = '30s';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('range')
                ->label('Range')
                ->schema([
                    Select::make('filter')
                        ->options([
                            '24h' => 'Last 24 hours',
                            '7d' => 'Last 7 days',
                            '14d' => 'Last 14 days',
                            '30d' => 'Last 30 days',
                            '3m' => 'Last 3 months',
                            '1y' => 'Last year',
                            'all' => 'All time',
                        ])
                        ->default($this->filter)
                        ->live(),
                ])
                ->action(function (array $data): void {
                    $this->filter = $data['filter'] ?? '7d';
                })
                ->color('gray'),
        ];
    }

    protected function getStats(): array
    {
        [$start, $end, $bucket] = $this->range();

        $total = VisitorSession::query()
            ->when($start, fn ($q) => $q->where('first_seen_at', '>=', $start))
            ->when($end, fn ($q) => $q->where('first_seen_at', '<=', $end))
            ->count('id');

        $spark = $this->sparkline($start, $end, $bucket);

        $prevStart = $start ? $start->subSeconds($end->diffInSeconds($start)) : null;
        $prevEnd = $start ? $start : null;

        $previous = 0;
        if ($prevStart && $prevEnd) {
            $previous = VisitorSession::query()
                ->whereBetween('first_seen_at', [$prevStart, $prevEnd])
                ->count('id');
        }

        $delta = $previous > 0
            ? round((($total - $previous) / max($previous, 1)) * 100)
            : ($total > 0 ? 100 : 0);

        $color = $delta >= 0 ? 'success' : 'danger';
        $desc = $delta >= 0 ? "{$delta}% increase" : abs($delta).'% decrease';

        return [
            Stat::make('Unique visitors', number_format($total))
                ->description($desc)
                ->descriptionIcon($delta >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->chart($spark)
                ->color($color),
        ];
    }

    /**
     * @return array{0: ?CarbonImmutable, 1: CarbonImmutable, 2: 'hour'|'day'|'month'}
     */
    protected function range(): array
    {
        $now = CarbonImmutable::now();

        return match ($this->filter) {
            '24h' => [$now->subDay(), $now, 'hour'],
            '7d' => [$now->subDays(7)->startOfDay(), $now, 'day'],
            '14d' => [$now->subDays(14)->startOfDay(), $now, 'day'],
            '30d' => [$now->subDays(30)->startOfDay(), $now, 'day'],
            '3m' => [$now->subMonths(3)->startOfDay(), $now, 'day'],
            '1y' => [$now->subYear()->startOfMonth(), $now, 'month'],
            'all' => [null, $now, 'month'],
            default => [$now->subDays(7)->startOfDay(), $now, 'day'],
        };
    }

    /**
     * Build a small sparkline with evenly spaced buckets.
     *
     * @param  'hour'|'day'|'month'  $bucket
     * @return array<int>
     */
    protected function sparkline(?CarbonImmutable $start, CarbonImmutable $end, string $bucket): array
    {
        if (! $start) {
            $first = VisitorSession::query()->min('first_seen_at');
            if (! $first) {
                return [];
            }
            $start = CarbonImmutable::parse($first);
        }

        $pointsTarget = 24;

        [$format, $period] = match ($bucket) {
            'hour' => ['Y-m-d H:00:00', CarbonPeriod::create($start->floorHour(), '1 hour', $end->ceilHour())],
            'day' => ['Y-m-d 00:00:00', CarbonPeriod::create($start->startOfDay(), '1 day', $end->endOfDay())],
            'month' => ['Y-m-01 00:00:00', CarbonPeriod::create($start->startOfMonth(), '1 month', $end->endOfMonth())],
        };

        $buckets = [];
        foreach ($period as $p) {
            $buckets[$p->format($format)] = 0;
        }
        if (count($buckets) > $pointsTarget) {
            $keys = array_keys($buckets);
            $step = (int) ceil(count($keys) / $pointsTarget);
            $buckets = array_intersect_key($buckets, array_flip(array_values(array_filter(
                array_map(fn ($i) => $keys[$i] ?? null, range(0, count($keys) - 1, $step))
            ))));
        }

        $groupSql = match ($bucket) {
            'hour' => "DATE_FORMAT(first_seen_at, '%Y-%m-%d %H:00:00')",
            'day' => "DATE_FORMAT(first_seen_at, '%Y-%m-%d 00:00:00')",
            'month' => "DATE_FORMAT(first_seen_at, '%Y-%m-01 00:00:00')",
        };

        $rows = VisitorSession::query()
            ->whereBetween('first_seen_at', [$start, $end])
            ->selectRaw("$groupSql as bucket, COUNT(*) as c")
            ->groupBy('bucket')
            ->orderBy('bucket')
            ->get();

        foreach ($rows as $row) {
            if (array_key_exists($row->bucket, $buckets)) {
                $buckets[$row->bucket] = (int) $row->c;
            }
        }

        return array_values($buckets);
    }
}
