<?php

namespace App\Services;

use App\Models\VisitorPageView;
use App\Models\VisitorSession;
use Illuminate\Http\Request;

class PageViewService
{
    public function __construct(
        protected VisitorSessionService $sessions
    ) {}

    public function record(Request $request, string $url, ?string $incomingVsid = null, ?string $explicitReferrer = null): VisitorPageView
    {
        $vsid = $request->cookie('vsid') ?: $incomingVsid;

        if (! $vsid || ! VisitorSession::query()->find($vsid)) {
            $session = $this->sessions->capture($request, $vsid ?: null);
            $vsid = $session->id;
        }

        $parsed = parse_url($url);
        $path = ($parsed['path'] ?? '').(isset($parsed['query']) ? '?'.$parsed['query'] : '');

        $referrer = $explicitReferrer ?: ($request->headers->get('referer') ?: null);

        $now = now();
        $recent = VisitorPageView::query()
            ->where('visitor_session_id', $vsid)
            ->where('path', $path ?: null)
            ->where('viewed_at', '>=', $now->copy()->subSeconds(2))
            ->latest('viewed_at')
            ->first();

        if ($recent) {
            return $recent;
        }

        return VisitorPageView::create([
            'visitor_session_id' => $vsid,
            'url' => $url,
            'referrer' => $referrer,
            'path' => $path ?: null,
            'viewed_at' => $now,
        ]);
    }
}
