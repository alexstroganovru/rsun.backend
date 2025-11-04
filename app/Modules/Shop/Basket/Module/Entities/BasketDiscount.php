<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Shop\Basket\Database\Factories\BasketDiscountFactory;
use Shop\Basket\Module\Dictionaries\BasketDictionary;
use Shop\Basket\Module\Dictionaries\BasketDiscountDictionary;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Entities\DiscountRule;

/**
 * @mixin IdeHelperBasketDiscount
 */
class BasketDiscount extends AbstractEntity
{
    use DeleteAt;
    use HasAlias;
    use HasFactory;

    public const string MORPH_ALIAS = BasketDiscountDictionary::MORPH_ALIAS;

    protected $table = BasketDiscountDictionary::TABLE;

    protected $fillable = [
        DiscountDictionary::FIELD_RELATION_ID,

        BasketDiscountDictionary::FIELD_TITLE,
        BasketDiscountDictionary::FIELD_APPLIED_VALUE,
    ];

    protected $guarded = [
        BasketDiscountDictionary::FIELD_ID,
        BasketDictionary::FIELD_RELATION_ID,

        DiscountDictionary::FIELD_RELATION_ID,
    ];

    protected $hidden = [
        BasketDiscountDictionary::FIELD_ID,
        BasketDictionary::FIELD_RELATION_ID,

        ModelDictionary::FIELD_PIVOT,
    ];

    public function getBasketId(): string
    {
        return $this->getAttribute(BasketDictionary::FIELD_RELATION_ID);
    }

    public function getDiscountId(): string
    {
        return $this->getAttribute(DiscountDictionary::FIELD_RELATION_ID);
    }

    public function discount(): BelongsTo
    {
        return $this->belongsTo(Discount::class, DiscountDictionary::FIELD_RELATION_ID)->latest();
    }

    public function ruleList(): HasMany
    {
        return $this->hasMany(DiscountRule::class, DiscountDictionary::FIELD_RELATION_ID)->oldest();
    }

    protected function casts(): array
    {
        return [
            BasketDiscountDictionary::FIELD_APPLIED_VALUE => 'integer',

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): BasketDiscountFactory
    {
        return BasketDiscountFactory::new();
    }
}
