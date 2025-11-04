<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Data\Coupon;

use Carbon\Carbon;
use OpenApi\Annotations as OA;
use Shop\Coupon\Module\Data\AbstractData;
use Shop\Coupon\Module\Enums\CouponTypeEnum;
use Spatie\LaravelData\Attributes\Validation\BooleanType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\IntegerType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="CreateCouponData",
 *    required={"type","code"},
 *
 *    @OA\Property(property="type", ref="#/components/schemas/CouponTypeEnum"),
 *    @OA\Property(property="code", type="string"),
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="value", type="int", default=0),
 *    @OA\Property(property="limit", type="int", default=-1),
 *    @OA\Property(property="is_multi", type="boolean", default=false),
 *    @OA\Property(property="start_at", type="string", format="date-time", nullable=true),
 *    @OA\Property(property="end_at", type="string", format="date-time", nullable=true),
 * )
 */
final class CreateCouponData extends AbstractData
{
    public function __construct(
        #[Required, Enum(CouponTypeEnum::class)]
        public readonly CouponTypeEnum $type,

        #[Required, StringType]
        public readonly string $code,

        #[Nullable, StringType]
        public readonly ?string $title = null,
        #[Nullable, StringType]
        public readonly ?string $annotation = null,

        #[Required, IntegerType]
        public readonly int $value = 0,

        #[Nullable, IntegerType]
        public readonly int $limit = -1,

        #[Nullable, BooleanType]
        public readonly bool $is_multi = false,

        public readonly ?Carbon $start_at = null,
        public readonly ?Carbon $end_at = null,
    ) {}
}
