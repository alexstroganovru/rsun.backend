<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Enums;

use App\Enums\Contracts\EnumContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="CouponTypeEnum",
 *     type="int",
 *     description="The type of the coupon",
 *     enum={"percentage", "fixedAmount"}
 * )
 */
enum CouponTypeEnum: int implements EnumContract
{
    case PERCENTAGE = 1;
    case FIXED_AMOUNT = 2;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'percentage' => self::PERCENTAGE,
            'fixedAmount' => self::FIXED_AMOUNT,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::PERCENTAGE => 'percentage',
            self::FIXED_AMOUNT => 'fixedAmount',
            default => throw new InvalidArgumentException(),
        };
    }
}
