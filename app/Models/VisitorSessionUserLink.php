<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property string $visitor_session_id
 * @property int $user_id
 * @property-read \App\Models\User $user
 * @property-read \App\Models\VisitorSession $visitorSession
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSessionUserLink newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSessionUserLink newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSessionUserLink query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSessionUserLink whereUserId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSessionUserLink whereVisitorSessionId($value)
 *
 * @mixin \Eloquent
 *
 * @noinspection PhpFullyQualifiedNameUsageInspection
 * @noinspection PhpUnnecessaryFullyQualifiedNameInspection
 */
class VisitorSessionUserLink extends Model
{
    protected $table = 'visitor_session_user_links';

    public $timestamps = false;

    protected $fillable = [
        'visitor_session_id',
        'user_id',
    ];

    public function visitorSession()
    {
        return $this->belongsTo(VisitorSession::class, 'visitor_session_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
