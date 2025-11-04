<?php

declare(strict_types=1);

namespace Http\Admin\Module\Enums;

use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use InvalidArgumentException;

enum ShopSubgroupEnum: int implements SubgroupEnumContract
{
    case DEFAULT = 0;
    case CATEGORY = 1;

    case BRAND = 2;

    case PRODUCT = 3;

    case COUPON = 4;
    case DISCOUNT = 5;

    public static function fromSlug(string $slug): ShopSubgroupEnum
    {
        return match ($slug) {
            'default' => self::DEFAULT,
            'category' => self::CATEGORY,
            'brand' => self::BRAND,
            'product' => self::PRODUCT,
            'coupon' => self::COUPON,
            'discount' => self::DISCOUNT,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::DEFAULT => 'default',
            self::CATEGORY => 'category',
            self::BRAND => 'brand',
            self::PRODUCT => 'product',
            self::COUPON => 'coupon',
            self::DISCOUNT => 'discount',
            default => throw new InvalidArgumentException(),
        };
    }
}
