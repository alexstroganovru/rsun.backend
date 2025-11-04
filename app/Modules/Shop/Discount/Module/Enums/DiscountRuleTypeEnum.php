<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Enums;

use App\Enums\Contracts\EnumContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="DiscountRuleTypeEnum",
 *     type="int",
 *     description="The rule type of the discount",
 *     enum={"totalPrice", "totalProducts", "specialProduct"}
 * )
 */
enum DiscountRuleTypeEnum: int implements EnumContract
{
    case TOTAL_PRICE = 1;
    case TOTAL_PRODUCTS = 2;
    case SPECIAL_PRODUCT = 3;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'totalPrice' => self::TOTAL_PRICE,
            'totalProducts' => self::TOTAL_PRODUCTS,
            'specialProduct' => self::SPECIAL_PRODUCT,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::TOTAL_PRICE => 'totalPrice',
            self::TOTAL_PRODUCTS => 'totalProducts',
            self::SPECIAL_PRODUCT => 'specialProduct',
            default => throw new InvalidArgumentException(),
        };
    }
}
