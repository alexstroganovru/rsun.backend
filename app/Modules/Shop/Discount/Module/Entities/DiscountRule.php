<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Entities;

use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Shop\Discount\Database\Factories\DiscountRuleFactory;
use Shop\Discount\Module\Dictionaries\DiscountRuleDictionary;
use Shop\Discount\Module\Enums\DiscountRuleSubTypeEnum;
use Shop\Discount\Module\Enums\DiscountRuleTypeEnum;

/**
 * @mixin IdeHelperDiscountRule
 */
class DiscountRule extends AbstractEntity
{
    use DeleteAt;
    use HasAlias;
    use HasFactory;

    public const string MORPH_ALIAS = DiscountRuleDictionary::MORPH_ALIAS;

    protected $table = DiscountRuleDictionary::TABLE;

    protected $fillable = [
        DiscountRuleDictionary::FIELD_TYPE,
        DiscountRuleDictionary::FIELD_SUBTYPE,

        DiscountRuleDictionary::FIELD_VALUE,
    ];

    protected function casts(): array
    {
        return [
            DiscountRuleDictionary::FIELD_TYPE => DiscountRuleTypeEnum::class,
            DiscountRuleDictionary::FIELD_SUBTYPE => DiscountRuleSubTypeEnum::class,

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): DiscountRuleFactory
    {
        return DiscountRuleFactory::new();
    }
}
