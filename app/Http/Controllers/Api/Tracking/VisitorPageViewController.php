<?php

namespace App\Http\Controllers\Api\Tracking;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Tracking\StoreVisitorPageViewRequest;
use App\Services\PageViewService;
use Illuminate\Http\JsonResponse;

class VisitorPageViewController extends Controller
{
    public function __construct(
        protected PageViewService $service
    ) {}

    public function store(StoreVisitorPageViewRequest $request): JsonResponse
    {
        $url = $request->string('url')->toString();
        $vsid = $request->cookie('vsid') ?: $request->string('vsid')->value();
        $referrer = $request->filled('referrer') ? $request->string('referrer')->toString() : null;

        $view = $this->service->record($request, $url, $vsid ?: null, $referrer);

        return response()->json([
            'success' => true,
            'data' => [
                'id' => $view->id,
                'visitor_session_id' => $view->visitor_session_id,
                'url' => $view->url,
                'referrer' => $view->referrer,
                'path' => $view->path,
                'viewed_at' => $view->viewed_at?->toISOString(),
            ],
        ]);
    }
}
