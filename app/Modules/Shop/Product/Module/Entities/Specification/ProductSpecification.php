<?php

declare(strict_types=1);

namespace Shop\Product\Module\Entities\Specification;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Contracts\HasStatus;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Shop\Product\Module\Dictionaries\ProductSpecificationDictionary;
use Shop\Product\Module\Entities\AbstractEntity;
use Shop\Product\Module\Events\ProductSpecificationCreated;

/**
 * @mixin IdeHelperProductSpecification
 */
class ProductSpecification extends AbstractEntity implements HasLog, HasStatus
{
    use DeleteAt;
    use HasAlias;

    public const string MORPH_ALIAS = ProductSpecificationDictionary::MORPH_ALIAS;

    protected $table = ProductSpecificationDictionary::TABLE;

    protected $fillable = [
        ProductSpecificationDictionary::FIELD_TITLE,
    ];

    protected $dispatchesEvents = [ModelDictionary::EVENT_BASE_CREATED => ProductSpecificationCreated::class];

    public function statusList(): HasMany
    {
        return $this->hasMany(
            ProductSpecificationStatus::class,
            ProductSpecificationDictionary::FIELD_RELATION_ID
        )->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(
            ProductSpecificationLog::class,
            ProductSpecificationDictionary::FIELD_RELATION_ID
        )->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }
}
