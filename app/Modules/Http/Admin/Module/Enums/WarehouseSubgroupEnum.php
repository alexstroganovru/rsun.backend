<?php

declare(strict_types=1);

namespace Http\Admin\Module\Enums;

use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use InvalidArgumentException;

enum WarehouseSubgroupEnum: int implements SubgroupEnumContract
{
    case DEFAULT = 0;

    case PRODUCT = 1;

    public static function fromSlug(string $slug): WarehouseSubgroupEnum
    {
        return match ($slug) {
            'warehouse' => self::DEFAULT,
            'warehouse_product' => self::PRODUCT,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::DEFAULT => 'warehouse',
            self::PRODUCT => 'warehouse_product',
            default => throw new InvalidArgumentException(),
        };
    }
}
