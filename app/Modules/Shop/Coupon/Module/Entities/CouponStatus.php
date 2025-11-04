<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Entities;

use App\Models\AbstractStatusModel;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Coupon\Module\Enums\CouponStatusEnum;

/**
 * @mixin IdeHelperCouponStatus
 */
class CouponStatus extends AbstractStatusModel
{
    protected $table = CouponDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [CouponDictionary::FIELD_STATUS => CouponStatusEnum::class];
    }
}
