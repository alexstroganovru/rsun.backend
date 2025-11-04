<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Entities;

use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Shop\Coupon\Database\Factories\CouponRuleFactory;
use Shop\Coupon\Module\Dictionaries\CouponRuleDictionary;
use Shop\Coupon\Module\Enums\CouponRuleSubTypeEnum;
use Shop\Coupon\Module\Enums\CouponRuleTypeEnum;

/**
 * @mixin IdeHelperCouponRule
 */
class CouponRule extends AbstractEntity
{
    use DeleteAt;
    use HasAlias;
    use HasFactory;

    public const string MORPH_ALIAS = CouponRuleDictionary::MORPH_ALIAS;

    protected $table = CouponRuleDictionary::TABLE;

    protected $fillable = [
        CouponRuleDictionary::FIELD_TYPE,
        CouponRuleDictionary::FIELD_SUBTYPE,

        CouponRuleDictionary::FIELD_VALUE,
    ];

    protected function casts(): array
    {
        return [
            CouponRuleDictionary::FIELD_TYPE => CouponRuleTypeEnum::class,
            CouponRuleDictionary::FIELD_SUBTYPE => CouponRuleSubTypeEnum::class,

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): CouponRuleFactory
    {
        return CouponRuleFactory::new();
    }
}
