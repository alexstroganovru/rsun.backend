<?php

declare(strict_types=1);

namespace Http\Admin\Module\Enums;

use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use InvalidArgumentException;

enum CrmSubgroupEnum: int implements SubgroupEnumContract
{
    case DEFAULT = 0;

    case REQUEST = 1;
    case ORDER = 2;

    case CLIENT = 3;
    case CLIENT_CUSTOMER = 30;
    case CLIENT_COMPANY = 31;

    public static function fromSlug(string $slug): CrmSubgroupEnum
    {
        return match ($slug) {
            'default' => self::DEFAULT,
            'request' => self::REQUEST,
            'order' => self::ORDER,
            'client.customer' => self::CLIENT_CUSTOMER,
            'client.company' => self::CLIENT_COMPANY,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::DEFAULT => 'default',
            self::REQUEST => 'request',
            self::ORDER => 'order',
            self::CLIENT_CUSTOMER => 'client.customer',
            self::CLIENT_COMPANY => 'client.company',
            default => throw new InvalidArgumentException(),
        };
    }
}
