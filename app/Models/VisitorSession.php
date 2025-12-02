<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property string|null $ip_address
 * @property string|null $user_agent
 * @property string|null $screen_resolution
 * @property int|null $color_depth
 * @property string|null $language
 * @property int|null $timezone_offset
 * @property string|null $platform
 * @property int|null $hardware_concurrency
 * @property bool|null $touch_support
 * @property bool|null $cookies_enabled
 * @property string|null $last_referrer
 * @property \Illuminate\Support\Carbon|null $first_seen_at
 * @property \Illuminate\Support\Carbon|null $last_seen_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\VisitorSessionUserLink> $userLinks
 * @property-read int|null $user_links_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\User> $users
 * @property-read int|null $users_count
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSession newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSession newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSession query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSession whereColorDepth($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSession whereCookiesEnabled($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSession whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSession whereFirstSeenAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSession whereHardwareConcurrency($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSession whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSession whereIpAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSession whereLanguage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSession whereLastReferrer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSession whereLastSeenAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSession wherePlatform($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSession whereScreenResolution($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSession whereTimezoneOffset($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSession whereTouchSupport($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSession whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSession whereUserAgent($value)
 *
 * @mixin \Eloquent
 *
 * @noinspection PhpFullyQualifiedNameUsageInspection
 * @noinspection PhpUnnecessaryFullyQualifiedNameInspection
 */
class VisitorSession extends Model
{
    protected $table = 'visitor_sessions';

    protected $primaryKey = 'id';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = [
        'id',
        'ip_address',
        'user_agent',
        'first_seen_at',
        'last_seen_at',
        'screen_resolution',
        'color_depth',
        'language',
        'timezone_offset',
        'platform',
        'hardware_concurrency',
        'touch_support',
        'cookies_enabled',
        'last_referrer',
    ];

    protected $casts = [
        'first_seen_at' => 'datetime',
        'last_seen_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'color_depth' => 'integer',
        'timezone_offset' => 'integer',
        'hardware_concurrency' => 'integer',
        'touch_support' => 'boolean',
        'cookies_enabled' => 'boolean',
    ];

    public function userLinks()
    {
        return $this->hasMany(\App\Models\VisitorSessionUserLink::class, 'visitor_session_id', 'id');
    }

    public function users()
    {
        return $this->belongsToMany(
            \App\Models\User::class,
            'visitor_session_user_links',
            'visitor_session_id',
            'user_id'
        );
    }
}
