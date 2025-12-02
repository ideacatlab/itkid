<?php

namespace App\Http\Controllers\Api\Admin;

use App\Services\Analytics\TopPagesService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AnalyticsController
{
    public function topPages(Request $request, TopPagesService $service): JsonResponse
    {
        $range = (string) $request->query('range', '7d');
        $limit = (int) $request->query('limit', 5);

        // Authorize however you prefer, e.g. hexa() / guards / policies…
        // abort_unless(hexa()->can('analytics.view'), 403);

        return response()->json([
            'data' => $service->topPages($range, $limit),
        ]);
    }
}
