<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $source_session_id
 * @property string $target_session_id
 * @property string $reason
 * @property string|null $shared_ip
 * @property string|null $previous_user_agent
 * @property string|null $new_user_agent
 * @property int $confidence
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\VisitorSession $source
 * @property-read \App\Models\VisitorSession $target
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSessionLink newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSessionLink newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSessionLink query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSessionLink whereConfidence($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSessionLink whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSessionLink whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSessionLink whereNewUserAgent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSessionLink wherePreviousUserAgent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSessionLink whereReason($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSessionLink whereSharedIp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSessionLink whereSourceSessionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSessionLink whereTargetSessionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VisitorSessionLink whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 *
 * @noinspection PhpFullyQualifiedNameUsageInspection
 * @noinspection PhpUnnecessaryFullyQualifiedNameInspection
 */
class VisitorSessionLink extends Model
{
    protected $table = 'visitor_session_links';

    protected $fillable = [
        'source_session_id',
        'target_session_id',
        'reason',
        'shared_ip',
        'previous_user_agent',
        'new_user_agent',
        'confidence',
    ];

    public function source()
    {
        return $this->belongsTo(VisitorSession::class, 'source_session_id', 'id');
    }

    public function target()
    {
        return $this->belongsTo(VisitorSession::class, 'target_session_id', 'id');
    }
}
