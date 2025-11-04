<?php

declare(strict_types=1);

namespace Project\Product\Module\Enums;

use App\Enums\Contracts\StatusTypeContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="ProjectProductStatusEnum",
 *     type="int",
 *     description="The status of the project product",
 *     enum={"new", "online", "offline"},
 *     default="new"
 * )
 */
enum ProjectProductStatusEnum: int implements StatusTypeContract
{
    case NEW = 0;
    case ONLINE = 1;
    case OFFLINE = 2;

    public static function default(): self
    {
        return self::NEW;
    }

    // ---

    public static function checkDisableAddInBasket(self $status): bool
    {
        return in_array($status, ProjectProductStatusEnum::disableAddInBasket(), true);
    }

    public static function availableAddInBasket(): array
    {
        return [self::ONLINE];
    }

    public static function disableAddInBasket(): array
    {
        return array_filter(
            self::cases(),
            static fn (self $case) => ! in_array($case, self::availableAddInBasket(), true)
        );
    }

    public static function checkDisableAddInOrder(self $status): bool
    {
        return in_array($status, ProjectProductStatusEnum::disableAddInOrder(), true);
    }

    public static function availableAddInOrder(): array
    {
        return [self::ONLINE];
    }

    public static function disableAddInOrder(): array
    {
        return array_filter(
            self::cases(),
            static fn (self $case) => ! in_array($case, self::availableAddInOrder(), true)
        );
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
