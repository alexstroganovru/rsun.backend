<?php

declare(strict_types=1);

namespace Default\Seo\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Default\Seo\Database\Factories\SeoFactory;
use Default\Seo\Module\Dictionaries\SeoDictionary;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * @mixin IdeHelperSeo
 */
class Seo extends AbstractEntity implements HasLog
{
    use DeleteAt;
    use HasAlias;
    use HasFactory;

    public const string MORPH_ALIAS = SeoDictionary::MORPH_ALIAS;

    protected $table = SeoDictionary::TABLE;

    protected $fillable = [
        SeoDictionary::FIELD_TITLE,
        SeoDictionary::FIELD_DESCRIPTION,
        SeoDictionary::FIELD_KEYWORDS,
    ];

    protected $hidden = [
        SeoDictionary::FIELD_ID,

        ModelDictionary::FIELD_MORPH_ID,
        ModelDictionary::FIELD_MORPH_TYPE,

        ModelDictionary::FIELD_CREATED_AT,
    ];

    public function logList(): HasMany
    {
        return $this->hasMany(SeoLog::class, SeoDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    public function model(): MorphTo
    {
        return $this->morphTo();
    }

    protected static function newFactory(): SeoFactory
    {
        return SeoFactory::new();
    }
}
