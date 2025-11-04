<?php

declare(strict_types=1);

namespace Project\Menu\Module\Enums;

use App\Data\Contracts\LogDataContract;
use App\Enums\Contracts\LogTypeContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;
use Project\Menu\Module\Data\ProjectMenu\Log\ChangeStatusProjectMenuLogData;
use Project\Menu\Module\Data\ProjectMenu\Log\UpdateProjectMenuLogData;
use Project\Menu\Module\Data\ProjectMenuElement\Log\ChangeStatusProjectMenuElementLogData;
use Project\Menu\Module\Data\ProjectMenuElement\Log\UpdateProjectMenuElementLogData;

/**
 * @OA\Schema(
 *     schema="ProjectMenuLogTypeEnum",
 *     type="int",
 *     description="The type log of the project menu",
 *     enum={
 *      "new",
 *      "update",
 *      "delete",
 *      "change-status",
 *      "element-new",
 *      "element-update",
 *      "element-delete",
 *      "element-change-status"
 *     },
 *     default="new"
 * )
 */
enum ProjectMenuLogTypeEnum: int implements LogTypeContract
{
    case NEW = 0;
    case UPDATE = 1;
    case DELETE = 2;
    case CHANGE_STATUS = 3;

    case ELEMENT_NEW = 4;
    case ELEMENT_UPDATE = 5;
    case ELEMENT_DELETE = 6;
    case ELEMENT_CHANGE_STATUS = 7;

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

            'element-new' => self::ELEMENT_NEW,
            'element-update' => self::ELEMENT_UPDATE,
            'element-delete' => self::ELEMENT_DELETE,
            'element-change-status' => self::ELEMENT_CHANGE_STATUS,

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

            self::ELEMENT_NEW => 'element-new',
            self::ELEMENT_UPDATE => 'element-update',
            self::ELEMENT_DELETE => 'element-delete',
            self::ELEMENT_CHANGE_STATUS => 'element-change-status',

            default => throw new InvalidArgumentException(),
        };
    }

    public function getData(array $attribute = []): array|LogDataContract
    {
        return match ($this) {
            self::UPDATE => UpdateProjectMenuLogData::from($attribute),
            self::CHANGE_STATUS => ChangeStatusProjectMenuLogData::from($attribute),

            self::ELEMENT_UPDATE => UpdateProjectMenuElementLogData::from($attribute),
            self::ELEMENT_CHANGE_STATUS => ChangeStatusProjectMenuElementLogData::from($attribute),

            default => $attribute,
        };
    }
}
