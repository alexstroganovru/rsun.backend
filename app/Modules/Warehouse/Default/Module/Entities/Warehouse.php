<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Contracts\HasStatus;
use App\Models\Traits\HasAlias;
use App\Models\Traits\UseUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Warehouse\Default\Database\Factories\WarehouseFactory;
use Warehouse\Default\Module\Dictionaries\WarehouseDictionary;
use Warehouse\Default\Module\Enums\WarehouseStatusEnum;
use Warehouse\Default\Module\Events\WarehouseCreated;
use Warehouse\Product\Module\Entities\WarehouseProduct;

/**
 * @mixin IdeHelperWarehouse
 */
class Warehouse extends AbstractEntity implements HasLog, HasStatus
{
    use HasAlias;
    use HasFactory;
    use SoftDeletes;
    use Traits\Caching;
    use UseUuid;

    public const string MORPH_ALIAS = WarehouseDictionary::MORPH_ALIAS;

    protected $table = WarehouseDictionary::TABLE;

    protected $fillable = [
        WarehouseDictionary::FIELD_TITLE,
    ];

    protected $dispatchesEvents = [ModelDictionary::EVENT_BASE_CREATED => WarehouseCreated::class];

    public function statusList(): HasMany
    {
        return $this->hasMany(WarehouseStatus::class, WarehouseDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(WarehouseLog::class, WarehouseDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    public function product(): HasOne
    {
        return $this->productList()->one();
    }

    public function productList(): HasMany
    {
        return $this->hasMany(WarehouseProduct::class, WarehouseDictionary::FIELD_RELATION_ID);
    }

    protected function casts(): array
    {
        return [
            WarehouseDictionary::FIELD_STATUS => WarehouseStatusEnum::class,

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): WarehouseFactory
    {
        return WarehouseFactory::new();
    }
}
