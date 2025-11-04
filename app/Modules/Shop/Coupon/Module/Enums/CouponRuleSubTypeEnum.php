<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Enums;

use App\Enums\Contracts\EnumContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="CouponRuleSubTypeEnum",
 *     type="int",
 *     description="The rule subtype of the coupon",
 *     enum={"and", "or"}
 * )
 */
enum CouponRuleSubTypeEnum: int implements EnumContract
{
    case AND = 1;
    case OR = 2;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'and' => self::AND,
            'or' => self::OR,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::AND => 'and',
            self::OR => 'or',
            default => throw new InvalidArgumentException(),
        };
    }
}
