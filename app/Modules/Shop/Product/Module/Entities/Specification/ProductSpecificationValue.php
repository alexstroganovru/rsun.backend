<?php

declare(strict_types=1);

namespace Shop\Product\Module\Entities\Specification;

use App\Dictionaries\ModelDictionary;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Dictionaries\ProductSpecificationDictionary;
use Shop\Product\Module\Dictionaries\ProductSpecificationValueDictionary;
use Shop\Product\Module\Entities\AbstractEntity;

/**
 * @mixin IdeHelperProductSpecificationValue
 */
class ProductSpecificationValue extends AbstractEntity
{
    use DeleteAt;
    use HasAlias;

    public const string MORPH_ALIAS = ProductSpecificationValueDictionary::MORPH_ALIAS;

    protected $table = ProductSpecificationValueDictionary::TABLE;

    protected $fillable = [
        ProductSpecificationDictionary::FIELD_RELATION_ID,
        ProductSpecificationValueDictionary::FIELD_VALUE,
    ];

    protected $guarded = [
        ProductSpecificationValueDictionary::FIELD_ID,

        ProductDictionary::FIELD_RELATION_ID,
        ProductSpecificationDictionary::FIELD_RELATION_ID,
    ];

    protected $hidden = [
        ProductSpecificationValueDictionary::FIELD_ID,

        ProductDictionary::FIELD_RELATION_ID,
        ProductSpecificationDictionary::FIELD_RELATION_ID,

        ModelDictionary::FIELD_PIVOT,
    ];

    protected $with = [ProductSpecificationValueDictionary::RELATIONSHIP_SPECIFICATION];

    public function getProductId(): string
    {
        return $this->getAttribute(ProductDictionary::FIELD_RELATION_ID);
    }

    public function getSpecificationId(): string
    {
        return $this->getAttribute(ProductSpecificationDictionary::FIELD_RELATION_ID);
    }

    public function specification(): BelongsTo
    {
        return $this->belongsTo(
            ProductSpecification::class,
            ProductSpecificationDictionary::FIELD_RELATION_ID
        );
    }
}
