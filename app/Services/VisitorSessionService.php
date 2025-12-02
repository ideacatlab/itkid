<?php

namespace App\Services;

use App\Models\VisitorSession;
use App\Models\VisitorSessionLink;
use App\Models\VisitorSessionUserLink;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class VisitorSessionService
{
    public function capture(Request $request, ?string $incomingId = null, array $meta = []): VisitorSession
    {
        $ip = $request->ip();
        $ua = (string) $request->header('User-Agent');
        $now = now();

        $meta = $this->sanitizeMeta($meta);

        if (! empty($meta['referrer'])) {
            $meta['last_referrer'] = (string) $meta['referrer'];
            unset($meta['referrer']);
        }

        // 1) Incoming ID path → update + try link
        if ($incomingId) {
            $existing = VisitorSession::query()->find($incomingId);
            if ($existing) {
                $existing->fill(array_filter([
                    'ip_address' => $ip,
                    'user_agent' => $ua,
                    'last_seen_at' => $now,
                ], fn ($v) => $v !== null));

                foreach ($meta as $k => $v) {
                    if ($v !== null) {
                        $existing->{$k} = $v;
                    }
                }

                $existing->save();

                // 🔗 NEW: attempt link on update as well
                $this->maybeLinkRecentByFingerprint($existing);

                $this->maybeLinkAuthenticatedUser($existing);

                return $existing;
            }
        }

        // 2) Reuse recent exact IP+UA → update + try link
        $recentWindow = now()->subHours(48);
        $match = VisitorSession::query()
            ->where('ip_address', $ip)
            ->where('user_agent', $ua)
            ->where('last_seen_at', '>=', $recentWindow)
            ->orderByDesc('last_seen_at')
            ->first();

        if ($match) {
            $match->fill(['last_seen_at' => $now]);

            foreach ($meta as $k => $v) {
                if ($v !== null) {
                    $match->{$k} = $v;
                }
            }

            $match->save();

            // 🔗 NEW: attempt link for reused session as well
            $this->maybeLinkRecentByFingerprint($match);

            $this->maybeLinkAuthenticatedUser($match);

            return $match;
        }

        // 3) Create new session → update + try link (already present)
        $session = VisitorSession::query()->create(array_merge([
            'id' => (string) Str::ulid(),
            'ip_address' => $ip,
            'user_agent' => $ua,
            'first_seen_at' => $now,
            'last_seen_at' => $now,
        ], $meta));

        $this->maybeLinkRecentByFingerprint($session);
        $this->maybeLinkAuthenticatedUser($session);

        return $session;
    }

    protected function sanitizeMeta(array $meta): array
    {
        return [
            'screen_resolution' => isset($meta['screen_resolution']) ? (string) $meta['screen_resolution'] : null,
            'color_depth' => isset($meta['color_depth']) ? (int) $meta['color_depth'] : null,
            'language' => isset($meta['language']) ? (string) $meta['language'] : null,
            'timezone_offset' => isset($meta['timezone_offset']) ? (int) $meta['timezone_offset'] : null,
            'platform' => isset($meta['platform']) ? (string) $meta['platform'] : null,
            'hardware_concurrency' => isset($meta['hardware_concurrency']) ? (int) $meta['hardware_concurrency'] : null,
            'touch_support' => array_key_exists('touch_support', $meta) ? (bool) $meta['touch_support'] : null,
            'cookies_enabled' => array_key_exists('cookies_enabled', $meta) ? (bool) $meta['cookies_enabled'] : null,
            'referrer' => isset($meta['referrer']) ? (string) $meta['referrer'] : null,
        ];
    }

    protected function maybeLinkRecentByFingerprint(VisitorSession $current): void
    {
        $ip = $current->ip_address;
        if (! $ip) {
            return;
        }

        $recent = VisitorSession::query()
            ->where('id', '!=', $current->id)
            ->where('ip_address', $ip)
            ->where('last_seen_at', '>=', now()->subHours(48))
            ->orderByDesc('last_seen_at')
            ->first();

        if (! $recent) {
            return;
        }

        $score = $this->fingerprintScore($current, $recent);

        if ($score >= 60) {
            VisitorSessionLink::query()->firstOrCreate(
                [
                    'source_session_id' => $recent->id,
                    'target_session_id' => $current->id,
                    'reason' => 'fingerprint_match',
                ],
                [
                    'shared_ip' => $ip,
                    'previous_user_agent' => $recent->user_agent,
                    'new_user_agent' => $current->user_agent,
                    'confidence' => $score,
                ]
            );
        }
    }

    protected function fingerprintScore(VisitorSession $a, VisitorSession $b): int
    {
        $score = 0;

        $W = [
            'ip' => 30,
            'ua' => 20,
            'screen' => 10,
            'tz' => 5,
            'lang' => 5,
            'platform' => 5,
            'hw' => 5,
            'ref_host' => 5,
            'color' => 2,
            'cookies' => 1,
            'touch' => 1,
        ];
        $max = array_sum($W); // 89

        if ($this->sameSubnet($a->ip_address, $b->ip_address)) {
            $score += $W['ip'];
        }
        if ($a->user_agent && $a->user_agent === $b->user_agent) {
            $score += $W['ua'];
        }
        if ($a->screen_resolution && $a->screen_resolution === $b->screen_resolution) {
            $score += $W['screen'];
        }
        if ($a->timezone_offset !== null && $a->timezone_offset === $b->timezone_offset) {
            $score += $W['tz'];
        }
        if ($a->language && $a->language === $b->language) {
            $score += $W['lang'];
        }
        if ($a->platform && $a->platform === $b->platform) {
            $score += $W['platform'];
        }
        if ($a->hardware_concurrency !== null && $a->hardware_concurrency === $b->hardware_concurrency) {
            $score += $W['hw'];
        }

        $hostA = $this->hostOf($a->last_referrer);
        $hostB = $this->hostOf($b->last_referrer);
        if ($hostA && $hostB && strcasecmp($hostA, $hostB) === 0) {
            $score += $W['ref_host'];
        }

        if ($a->color_depth !== null && $a->color_depth === $b->color_depth) {
            $score += $W['color'];
        }
        if ($a->cookies_enabled !== null && $a->cookies_enabled === $b->cookies_enabled) {
            $score += $W['cookies'];
        }
        if ($a->touch_support !== null && $a->touch_support === $b->touch_support) {
            $score += $W['touch'];
        }

        return (int) round(($score / max(1, $max)) * 100);
    }

    // IPv4 /24 or IPv6 /64 (very rough) + loopback handling
    protected function sameSubnet(?string $a, ?string $b): bool
    {
        if (! $a || ! $b) {
            return false;
        }
        if ($a === $b) {
            return true;
        }

        // Loopback both sides?
        $loopbacks = ['127.0.0.1', '::1'];
        if (in_array($a, $loopbacks, true) && in_array($b, $loopbacks, true)) {
            return true;
        }

        $is4a = filter_var($a, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4);
        $is4b = filter_var($b, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4);
        $is6a = filter_var($a, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6);
        $is6b = filter_var($b, FILTER_VALIDATE_IP, FILTER_FLAG_IPV6);

        if ($is4a && $is4b) {
            [$a1,$a2,$a3] = array_pad(explode('.', $a), 4, null);
            [$b1,$b2,$b3] = array_pad(explode('.', $b), 4, null);

            return $a1 === $b1 && $a2 === $b2 && $a3 === $b3; // /24
        }

        if ($is6a && $is6b) {
            $na = strtolower((string) $a);
            $nb = strtolower((string) $b);
            // "prefix" compare first 4 hextets as a crude /64 check
            $ha = explode(':', $na);
            $hb = explode(':', $nb);

            return ($ha[0] ?? '') === ($hb[0] ?? '')
                && ($ha[1] ?? '') === ($hb[1] ?? '')
                && ($ha[2] ?? '') === ($hb[2] ?? '')
                && ($ha[3] ?? '') === ($hb[3] ?? '');
        }

        return false;
    }

    protected function hostOf(?string $url): ?string
    {
        if (! $url) {
            return null;
        }
        $host = parse_url($url, PHP_URL_HOST);

        return $host ? strtolower($host) : null;
    }

    protected function maybeLinkAuthenticatedUser(VisitorSession $session): void
    {
        $userId = $this->resolveAuthenticatedUserId();
        if (! $userId) {
            return;
        }

        VisitorSessionUserLink::query()->firstOrCreate([
            'visitor_session_id' => $session->id,
            'user_id' => $userId,
        ]);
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

        return auth()->user()?->id;
    }

    public function linkToUser(VisitorSession $session, int $userId): void
    {
        VisitorSessionUserLink::query()->firstOrCreate([
            'visitor_session_id' => $session->id,
            'user_id' => $userId,
        ]);
    }
}
