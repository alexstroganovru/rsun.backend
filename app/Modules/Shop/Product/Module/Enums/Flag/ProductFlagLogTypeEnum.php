<?php

declare(strict_types=1);

namespace Shop\Product\Module\Enums\Flag;

use App\Data\Contracts\LogDataContract;
use App\Enums\Contracts\LogTypeContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;
use Shop\Product\Module\Data\Product\Flag\Log\UpdateProductFlagLogData;

/**
 * @OA\Schema(
 *     schema="ProductFlagLogTypeEnum",
 *     type="int",
 *     description="The type log of the product flag",
 *     enum={"new", "update", "delete"},
 *     default="new"
 * )
 */
enum ProductFlagLogTypeEnum: int implements LogTypeContract
{
    case NEW = 0;
    case UPDATE = 1;
    case DELETE = 2;

    public static function default(): self
    {
        return self::NEW;
    }

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'new' => self::NEW,
            'update' => self::UPDATE,
            'delete' => self::DELETE,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::NEW => 'new',
            self::UPDATE => 'update',
            self::DELETE => 'delete',
            default => throw new InvalidArgumentException(),
        };
    }

    public function getData(array $attribute = []): array|LogDataContract
    {
        return match ($this) {
            self::UPDATE => UpdateProductFlagLogData::from($attribute),
            default => $attribute,
        };
    }
}
