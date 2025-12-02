<?php

namespace App\Services\Analytics;

use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class TopPagesService
{
    /**
     * @return \Illuminate\Support\Collection<int, array{path: string|null, unique_visitors: int}>
     */
    public function topPages(string $range = '7d', int $limit = 5): Collection
    {
        [$start, $end] = $this->rangeWindow($range);

        // Use the query builder (NOT Eloquent) to avoid hidden ORDER BYs.
        return DB::table('visitor_page_views')
            ->when($start, fn ($q) => $q->where('viewed_at', '>=', $start))
            ->when($end, fn ($q) => $q->where('viewed_at', '<=', $end))
            ->selectRaw('path, COUNT(DISTINCT visitor_session_id) AS unique_visitors')
            ->groupBy('path')
            // explicit, FULL_GROUP_BY-safe ordering:
            ->orderByDesc('unique_visitors')
            ->orderBy('path')
            ->limit($limit)
            ->get()
            ->map(fn ($row) => [
                'path' => $row->path,
                'unique_visitors' => (int) $row->unique_visitors,
            ]);
    }

    /**
     * @return array{0: ?\Carbon\CarbonImmutable, 1: \Carbon\CarbonImmutable}
     */
    protected function rangeWindow(string $range): array
    {
        $now = CarbonImmutable::now();

        return match ($range) {
            '24h' => [$now->subDay(), $now],
            '7d' => [$now->subDays(7)->startOfDay(), $now],
            '14d' => [$now->subDays(14)->startOfDay(), $now],
            '30d' => [$now->subDays(30)->startOfDay(), $now],
            '3m' => [$now->subMonths(3)->startOfDay(), $now],
            '1y' => [$now->subYear()->startOfMonth(), $now],
            'all' => [null, $now],
            default => [$now->subDays(7)->startOfDay(), $now],
        };
    }
}
