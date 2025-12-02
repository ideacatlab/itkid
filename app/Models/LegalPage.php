<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $slug
 * @property string $title
 * @property string $content
 * @property bool $published
 * @property int $nav_order
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 *
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LegalPage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LegalPage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LegalPage query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LegalPage whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LegalPage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LegalPage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LegalPage whereNavOrder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LegalPage wherePublished($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LegalPage whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LegalPage whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|LegalPage whereUpdatedAt($value)
 *
 * @mixin \Eloquent
 *
 * @noinspection PhpFullyQualifiedNameUsageInspection
 * @noinspection PhpUnnecessaryFullyQualifiedNameInspection
 */
class LegalPage extends Model
{
    /** @use HasFactory<\Database\Factories\LegalPageFactory> */
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'slug',
        'title',
        'content',
        'published',
        'nav_order',
    ];

    /**
     * The attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'published' => 'boolean',
            'nav_order' => 'integer',
        ];
    }
}
