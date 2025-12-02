<?php

namespace App\Models;

use App\Enums\TrackingPosition;
use App\Enums\TrackingStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 * @property string $content
 * @property mixed $status
 * @property mixed $position
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TrackingCode newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TrackingCode newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TrackingCode query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TrackingCode whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TrackingCode whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TrackingCode whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TrackingCode wherePosition($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TrackingCode whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TrackingCode whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|TrackingCode whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 *
 * @noinspection PhpFullyQualifiedNameUsageInspection
 * @noinspection PhpUnnecessaryFullyQualifiedNameInspection
 */
class TrackingCode extends Model
{
    /** @use HasFactory<\Database\Factories\TrackingCodeFactory> */
    use HasFactory;

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'title',
        'content',
        'status',
        'position',
    ];

    /**
     * @return array<string, string|class-string>
     */
    protected function casts(): array
    {
        return [
            'status' => TrackingStatus::class,
            'position' => TrackingPosition::class,
        ];
    }
}
