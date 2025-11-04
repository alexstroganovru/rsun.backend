<?php

declare(strict_types=1);

namespace Shop\Category\Module\Enums;

use App\Data\Contracts\LogDataContract;
use App\Enums\Contracts\LogTypeContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;
use Shop\Category\Module\Data\Category\Log\ChangeStatusCategoryLogData;
use Shop\Category\Module\Data\Category\Log\UpdateCategoryLogData;

/**
 * @OA\Schema(
 *     schema="CategoryLogTypeEnum",
 *     type="int",
 *     description="The type log of the category",
 *     enum={"new", "update", "delete", "change-status"},
 *     default="new"
 * )
 */
enum CategoryLogTypeEnum: int implements LogTypeContract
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
            self::UPDATE => UpdateCategoryLogData::from($attribute),
            self::CHANGE_STATUS => ChangeStatusCategoryLogData::from($attribute),
            default => $attribute,
        };
    }
}
