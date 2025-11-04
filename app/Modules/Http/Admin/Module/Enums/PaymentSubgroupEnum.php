<?php

declare(strict_types=1);

namespace Http\Admin\Module\Enums;

use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use InvalidArgumentException;

enum PaymentSubgroupEnum: int implements SubgroupEnumContract
{
    case DEFAULT = 0;
    case INVOICE = 1;

    public static function fromSlug(string $slug): PaymentSubgroupEnum
    {
        return match ($slug) {
            'default' => self::DEFAULT,
            'invoice' => self::INVOICE,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::DEFAULT => 'default',
            self::INVOICE => 'invoice',
            default => throw new InvalidArgumentException(),
        };
    }
}
