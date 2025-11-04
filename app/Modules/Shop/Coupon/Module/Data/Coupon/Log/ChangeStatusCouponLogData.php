<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Data\Coupon\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Shop\Coupon\Module\Data\AbstractData;
use Shop\Coupon\Module\Enums\CouponStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="ChangeStatusCouponLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/CouponStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/CouponStatusEnum"),
 * )
 */
final class ChangeStatusCouponLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(CouponStatusEnum::class)]
        public readonly CouponStatusEnum $old_status,
        #[Required, Enum(CouponStatusEnum::class)]
        public readonly CouponStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
