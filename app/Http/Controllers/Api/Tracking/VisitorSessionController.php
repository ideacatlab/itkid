<?php

namespace App\Http\Controllers\Api\Tracking;

use App\Http\Controllers\Controller;
use App\Services\VisitorSessionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class VisitorSessionController extends Controller
{
    public function __construct(
        protected VisitorSessionService $service
    ) {}

    public function beat(Request $request): JsonResponse
    {
        $incomingId = $request->cookie('vsid') ?? ($request->string('vsid')->value() ?: null);

        $rawVsmx = $request->cookie('__vsmx');

        $meta = $this->parseMetaCookie($rawVsmx);

        if (empty($meta['referrer'])) {
            $hdrRef = (string) $request->headers->get('referer');
            if ($hdrRef !== '') {
                $meta['referrer'] = $hdrRef;
            }
        }

        $session = $this->service->capture($request, $incomingId, $meta);

        if ($userId = $this->resolveAuthenticatedUserId()) {
            $this->service->linkToUser($session, $userId);
        }

        return response()
            ->json([
                'vsid' => $session->id,
                'first_seen_at' => optional($session->first_seen_at)->toISOString(),
                'last_seen_at' => optional($session->last_seen_at)->toISOString(),
            ])
            ->cookie(
                'vsid',
                $session->id,
                60 * 24 * 180,
                '/',
                null,
                $request->isSecure(),
                true,
                false,
                'Lax'
            );
    }

    protected function resolveAuthenticatedUserId(): ?int
    {
        foreach (array_keys(config('auth.guards', [])) as $guard) {
            try {
                if (auth($guard)->check()) {
                    return auth($guard)->id();
                }
            } catch (\Throwable) {
            }
        }

        return auth()->id() ?: null;
    }

    /**
     * Safely decode the __vsmx cookie (base64 JSON).
     * Only whitelisted keys are returned.
     */
    protected function parseMetaCookie(?string $encoded): array
    {
        if (! $encoded) {
            return [];
        }

        try {
            $encoded = trim($encoded, "\"' \t\n\r\0\x0B");

            // 2) Always URL-decode; cookie values often have %3D etc.
            $encoded = rawurldecode($encoded);

            // 3) Try normal base64 first (be lenient)
            $json = base64_decode($encoded, false);

            // 4) If that failed, try URL-safe base64 variant (-_ instead of +/)
            if ($json === false || $json === '') {
                $encodedUrlSafe = strtr($encoded, '-_', '+/');
                // Add missing padding if needed
                $pad = strlen($encodedUrlSafe) % 4;
                if ($pad > 0) {
                    $encodedUrlSafe .= str_repeat('=', 4 - $pad);
                }
                $json = base64_decode($encodedUrlSafe, false);
            }

            if ($json === false || $json === '') {
                return [];
            }

            $data = json_decode($json, true);
            if (! is_array($data)) {
                return [];
            }
        } catch (\Throwable) {
            return [];
        }

        // Whitelist + sanitize
        $out = [];
        foreach (
            [
                'screen_resolution',
                'color_depth',
                'language',
                'timezone_offset',
                'platform',
                'hardware_concurrency',
                'touch_support',
                'referrer',
                'cookies_enabled',
            ] as $k
        ) {
            if (array_key_exists($k, $data)) {
                $out[$k] = $data[$k];
            }
        }

        return $out;
    }
}
