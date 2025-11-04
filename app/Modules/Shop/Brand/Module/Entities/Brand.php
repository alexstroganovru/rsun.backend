<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Contracts\HasStatus;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use App\Models\Traits\HasParent;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Media\Default\Module\Entities\Contracts\HasMedia;
use Shop\Brand\Database\Factories\BrandFactory;
use Shop\Brand\Module\Dictionaries\BrandDictionary;
use Shop\Brand\Module\Enums\BrandStatusEnum;
use Shop\Brand\Module\Events\BrandCreated;
use Shop\Product\Module\Entities\Product;

/**
 * @mixin IdeHelperBrand
 */
class Brand extends AbstractEntity implements HasLog, HasMedia, HasStatus
{
    use DeleteAt;
    use HasAlias;
    use HasFactory;
    use HasParent;
    use Traits\Media;

    public const string MORPH_ALIAS = BrandDictionary::MORPH_ALIAS;

    protected $table = BrandDictionary::TABLE;

    protected $fillable = [
        BrandDictionary::FIELD_PARENT_ID,

        BrandDictionary::FIELD_TITLE,
    ];

    protected $guarded = [
        BrandDictionary::FIELD_ID,
        BrandDictionary::FIELD_PARENT_ID,
    ];

    protected $hidden = [
        BrandDictionary::FIELD_ID,
        BrandDictionary::FIELD_PARENT_ID,

        ModelDictionary::FIELD_PIVOT,
    ];

    protected $dispatchesEvents = [ModelDictionary::EVENT_BASE_CREATED => BrandCreated::class];

    public function statusList(): HasMany
    {
        return $this->hasMany(BrandStatus::class, BrandDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(BrandLog::class, BrandDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    public function productList(): HasMany
    {
        return $this->hasMany(Product::class, BrandDictionary::FIELD_RELATION_ID);
    }

    protected function casts(): array
    {
        return [
            BrandDictionary::FIELD_STATUS => BrandStatusEnum::class,

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): BrandFactory
    {
        return BrandFactory::new();
    }
}
