<?php

declare(strict_types=1);

namespace Shop\Product\Module\Enums\Specification;

use App\Enums\Contracts\StatusTypeContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="ProductSpecificationStatusEnum",
 *     type="int",
 *     description="The status of the product specification",
 *     enum={"new", "online", "offline"},
 *     default="new"
 * )
 */
enum ProductSpecificationStatusEnum: int implements StatusTypeContract
{
    case NEW = 0;
    case ONLINE = 1;
    case OFFLINE = 2;

    public static function default(): self
    {
        return self::NEW;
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
