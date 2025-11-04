<?php

declare(strict_types=1);

namespace Shop\Product\Module\Entities\Flag;

use App\Models\Contracts\HasLog;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use App\Models\Traits\Slug\HasSlug;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Shop\Product\Module\Dictionaries\ProductFlagDictionary;
use Shop\Product\Module\Entities\AbstractEntity;

/**
 * @mixin IdeHelperProductFlag
 */
class ProductFlag extends AbstractEntity implements HasLog
{
    use DeleteAt;
    use HasAlias;
    use HasSlug;

    public const string MORPH_ALIAS = ProductFlagDictionary::MORPH_ALIAS;

    protected $table = ProductFlagDictionary::TABLE;

    protected $fillable = [
        ProductFlagDictionary::FIELD_TITLE,

        ProductFlagDictionary::FIELD_BG_COLOR,
        ProductFlagDictionary::FIELD_COLOR,
    ];

    public function canMassChangeSlug(): bool
    {
        return true;
    }

    public function getFieldBySlug(): string|int
    {
        return ProductFlagDictionary::FIELD_TITLE;
    }

    public function logList(): HasMany
    {
        return $this->hasMany(ProductFlagLog::class, ProductFlagDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }
}
