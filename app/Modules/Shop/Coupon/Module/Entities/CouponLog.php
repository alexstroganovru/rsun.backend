<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Coupon\Module\Enums\CouponLogTypeEnum;

/**
 * @mixin IdeHelperCouponLog
 */
class CouponLog extends AbstractLogModel
{
    protected $table = CouponDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => CouponLogTypeEnum::class];
    }
}
