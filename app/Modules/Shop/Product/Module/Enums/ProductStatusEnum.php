<?php

declare(strict_types=1);

namespace Shop\Product\Module\Enums;

use App\Enums\Contracts\StatusTypeContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="ProductStatusEnum",
 *     type="int",
 *     description="The status of the product",
 *     enum={"new", "online", "offline"},
 *     default="new"
 * )
 */
enum ProductStatusEnum: int implements StatusTypeContract
{
    case NEW = 0;
    case ONLINE = 1;
    case OFFLINE = 2;

    public static function default(): self
    {
        return self::NEW;
    }

    public static function checkDisabledAddInBasket(self $status): bool
    {
        return in_array($status, self::disableAddInBasket(), true);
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
        return in_array($status, self::disableAddInOrder(), true);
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
