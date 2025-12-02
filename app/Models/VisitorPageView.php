<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $visitor_session_id
 * @property string $url
 * @property string|null $referrer
 * @property string|null $path
 * @property \Illuminate\Support\Carbon $viewed_at
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\VisitorSession $visitorSession
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorPageView newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorPageView newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorPageView query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorPageView whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorPageView whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorPageView wherePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorPageView whereReferrer($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorPageView whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorPageView whereUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorPageView whereViewedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorPageView whereVisitorSessionId($value)
 *
 * @mixin \Eloquent
 *
 * @noinspection PhpFullyQualifiedNameUsageInspection
 * @noinspection PhpUnnecessaryFullyQualifiedNameInspection
 */
class VisitorPageView extends Model
{
    use HasFactory;

    protected $table = 'visitor_page_views';

    protected $fillable = [
        'visitor_session_id',
        'url',
        'referrer',
        'path',
        'viewed_at',
    ];

    protected $casts = [
        'viewed_at' => 'datetime',
    ];

    public function visitorSession()
    {
        return $this->belongsTo(VisitorSession::class, 'visitor_session_id', 'id');
    }
}
