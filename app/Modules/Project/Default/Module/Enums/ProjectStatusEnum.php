<?php

declare(strict_types=1);

namespace Project\Default\Module\Enums;

use App\Enums\Contracts\StatusTypeContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="ProjectStatusEnum",
 *     type="int",
 *     description="The status of the project",
 *     enum={"new", "online", "offline"},
 *     default="new"
 * )
 */
enum ProjectStatusEnum: int implements StatusTypeContract
{
    case NEW = 0;
    case ONLINE = 1;
    case OFFLINE = 2;

    public static function default(): self
    {
        return self::NEW;
    }

    // ---

    public static function checkDisableChange(self $status): bool
    {
        return in_array($status, self::disableChange(), true);
    }

    public static function disableChange(): array
    {
        return [self::OFFLINE];
    }

    public static function checkDisableDelete(self $status): bool
    {
        return in_array($status, self::disableDelete(), true);
    }

    public static function disableDelete(): array
    {
        return self::disableChange();
    }

    // ---

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'new' => self::NEW,
            'online' => self::ONLINE,
            'offline' => self::OFFLINE,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::NEW => 'new',
            self::ONLINE => 'online',
            self::OFFLINE => 'offline',
            default => throw new InvalidArgumentException(),
        };
    }
}
