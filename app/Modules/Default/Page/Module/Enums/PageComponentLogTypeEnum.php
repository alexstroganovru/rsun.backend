<?php

declare(strict_types=1);

namespace Default\Page\Module\Enums;

use App\Data\Contracts\LogDataContract;
use App\Enums\Contracts\LogTypeContract;
use Default\Page\Module\Data\PageComponent\Log\ChangeStatusPageComponentLogData;
use Default\Page\Module\Data\PageComponent\Log\UpdatePageComponentLogData;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="PageComponentLogTypeEnum",
 *     type="int",
 *     description="The type log of the page component",
 *     enum={"new", "update", "delete", "change-status"},
 *     default="new"
 * )
 */
enum PageComponentLogTypeEnum: int implements LogTypeContract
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
            self::UPDATE => UpdatePageComponentLogData::from($attribute),
            self::CHANGE_STATUS => ChangeStatusPageComponentLogData::from($attribute),
            default => $attribute,
        };
    }
}
