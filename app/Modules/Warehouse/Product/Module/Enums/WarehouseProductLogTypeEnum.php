<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Enums;

use App\Data\Contracts\LogDataContract;
use App\Enums\Contracts\LogTypeContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;
use Warehouse\Product\Module\Data\WarehouseProduct\Log\ChangeStatusWarehouseProductLogData;
use Warehouse\Product\Module\Data\WarehouseProduct\Log\UpdateWarehouseProductLogData;

/**
 * @OA\Schema(
 *     schema="WarehouseProductLogTypeEnum",
 *     type="int",
 *     description="The type log of the warehouse product",
 *     enum={"new", "update", "delete", "change-status"},
 *     default="new"
 * )
 */
enum WarehouseProductLogTypeEnum: int implements LogTypeContract
{
    case NEW = 0;
    case UPDATE = 1;
    case DELETE = 2;
    case CHANGE_STATUS = 3;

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
            'change-status' => self::CHANGE_STATUS,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::NEW => 'new',
            self::UPDATE => 'update',
            self::DELETE => 'delete',
            self::CHANGE_STATUS => 'change-status',
            default => throw new InvalidArgumentException(),
        };
    }

    public function getData(array $attribute = []): array|LogDataContract
    {
        return match ($this) {
            self::UPDATE => UpdateWarehouseProductLogData::from($attribute),
            self::CHANGE_STATUS => ChangeStatusWarehouseProductLogData::from($attribute),
            default => $attribute,
        };
    }
}
