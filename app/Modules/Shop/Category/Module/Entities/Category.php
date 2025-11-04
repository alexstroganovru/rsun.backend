<?php

declare(strict_types=1);

namespace Shop\Category\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Contracts\HasStatus;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use App\Models\Traits\Slug\HasSlugPath;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Shop\Category\Database\Factories\CategoryFactory;
use Shop\Category\Module\Dictionaries\CategoryDictionary;
use Shop\Category\Module\Enums\CategoryStatusEnum;
use Shop\Category\Module\Events\CategoryCreated;
use Shop\Product\Module\Dictionaries\ProductSpecificationDictionary;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Entities\Specification\ProductSpecification;

/**
 * @mixin IdeHelperCategory
 */
class Category extends AbstractEntity implements HasLog, HasStatus
{
    use DeleteAt;
    use HasAlias;
    use HasFactory;
    use HasSlugPath;

    public const string MORPH_ALIAS = CategoryDictionary::MORPH_ALIAS;

    protected $table = CategoryDictionary::TABLE;

    protected $fillable = [
        CategoryDictionary::FIELD_PARENT_ID,

        CategoryDictionary::FIELD_TITLE,
        CategoryDictionary::FIELD_ANNOTATION,
        CategoryDictionary::FIELD_DESCRIPTION,
    ];

    protected $hidden = [
        CategoryDictionary::FIELD_ID,
        CategoryDictionary::FIELD_PARENT_ID,

        UrlDictionary::FIELD_PATH,

        ModelDictionary::FIELD_PIVOT,
    ];

    protected $dispatchesEvents = [ModelDictionary::EVENT_BASE_CREATED => CategoryCreated::class];

    public function canMassChangeSlug(): bool
    {
        return true;
    }

    public function getFieldBySlug(): string
    {
        return CategoryDictionary::FIELD_TITLE;
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(CategoryStatus::class, CategoryDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(CategoryLog::class, CategoryDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    public function productList(): HasMany
    {
        return $this->hasMany(Product::class, CategoryDictionary::FIELD_RELATION_ID);
    }

    public function specificationList(): BelongsToMany
    {
        return $this->belongsToMany(
            ProductSpecification::class,
            CategoryDictionary::TABLE_MANY_SPECIFICATIONS,
            CategoryDictionary::FIELD_RELATION_ID,
            ProductSpecificationDictionary::FIELD_RELATION_ID
        );
    }

    protected function casts(): array
    {
        return [
            CategoryDictionary::FIELD_STATUS => CategoryStatusEnum::class,

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): CategoryFactory
    {
        return CategoryFactory::new();
    }
}
