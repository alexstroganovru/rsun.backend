<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Coupon\Module\Enums\CouponStatusEnum;

final class CouponCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(Coupon $coupon)
    {
        $coupon->statusList()->create([CouponDictionary::FIELD_STATUS => CouponStatusEnum::default()]);
    }
}
