<?php

declare(strict_types=1);

namespace Http\Admin\Module\Enums;

use App\Enums\Contracts\EnumContract;
use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use InvalidArgumentException;

enum GroupEnum: int implements EnumContract
{
    case CRM = 0;
    case SHOP = 1;
    case PAYMENT = 2;
    case WAREHOUSE = 3;
    case SETTING = 4;

    public static function fromSlug(string $slug): EnumContract
    {
        return match ($slug) {
            'crm' => self::CRM,
            'shop' => self::SHOP,
            'payment' => self::PAYMENT,
            'warehouse' => self::WAREHOUSE,
            'setting' => self::SETTING,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::CRM => 'crm',
            self::SHOP => 'shop',
            self::PAYMENT => 'payment',
            self::WAREHOUSE => 'warehouse',
            self::SETTING => 'setting',
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSubgroupCases(): array
    {
        return match ($this) {
            self::CRM => CrmSubgroupEnum::cases(),
            self::SHOP => ShopSubgroupEnum::cases(),
            self::PAYMENT => PaymentSubgroupEnum::cases(),
            self::WAREHOUSE => WarehouseSubgroupEnum::cases(),
            self::SETTING => SettingSubgroupEnum::cases(),
            default => throw new InvalidArgumentException(),
        };
    }

    public function availableForThisGroup(SubgroupEnumContract $subGroup): bool
    {
        return in_array($subGroup, $this->getSubgroupCases(), true);
    }
}
