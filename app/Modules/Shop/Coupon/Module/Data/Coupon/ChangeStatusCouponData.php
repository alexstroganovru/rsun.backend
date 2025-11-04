<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Data\Coupon;

use OpenApi\Annotations as OA;
use Shop\Coupon\Module\Data\AbstractData;
use Shop\Coupon\Module\Enums\CouponStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="ChangeStatusCouponData",
 *    required={"status"},
 *
 *    @OA\Property(property="status", ref="#/components/schemas/CouponStatusEnum"),
 *    @OA\Property(property="notes", type="string", nullable=true),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusCouponData extends AbstractData
{
    public function __construct(
        #[Required, Enum(CouponStatusEnum::class)]
        public readonly CouponStatusEnum $status,

        #[Nullable, StringType]
        public readonly ?string $notes = null,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
