<?php

declare(strict_types=1);

namespace Default\Url\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Traits\HasAlias;
use Default\Url\Database\Factories\UrlFactory;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @mixin IdeHelperUrl
 */
class Url extends AbstractEntity
{
    use HasAlias;
    use HasFactory;

    public const string MORPH_ALIAS = UrlDictionary::MORPH_ALIAS;

    public $timestamps = false;

    protected $table = UrlDictionary::TABLE;

    protected $fillable = [
        UrlDictionary::FIELD_PARENT_ID,
        UrlDictionary::FIELD_SLUG,
        UrlDictionary::FIELD_PATH,
    ];

    protected $hidden = [
        UrlDictionary::FIELD_ID,

        ModelDictionary::FIELD_MORPH_TYPE,
        ModelDictionary::FIELD_MORPH_ID,

        'laravel_through_key',
    ];

    public function getRouteKeyName(): string
    {
        return UrlDictionary::FIELD_PATH;
    }

    public function getPath(): string
    {
        return $this->getAttribute(UrlDictionary::FIELD_PATH);
    }

    public function model(): MorphTo
    {
        return $this->morphTo();
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, UrlDictionary::FIELD_PARENT_ID)->setModel($this);
    }

    protected static function newFactory(): UrlFactory
    {
        return UrlFactory::new();
    }
}
