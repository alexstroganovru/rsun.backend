<?php

declare(strict_types=1);

namespace Http\Admin\Module\Enums;

use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use InvalidArgumentException;

enum SettingSubgroupEnum: int implements SubgroupEnumContract
{
    case DEFAULT = 0;
    case COMPONENT = 1;

    public static function fromSlug(string $slug): SettingSubgroupEnum
    {
        return match ($slug) {
            'default' => self::DEFAULT,
            'component' => self::COMPONENT,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::DEFAULT => 'default',
            self::COMPONENT => 'component',
            default => throw new InvalidArgumentException(),
        };
    }
}
