<?php

declare(strict_types=1);

namespace Default\Page\Module\Enums;

use App\Enums\Contracts\StatusTypeContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="PageComponentStatusEnum",
 *     type="int",
 *     description="The status of the page component",
 *     enum={"new", "online", "offline", "draft"},
 *     default="new"
 * )
 */
enum PageComponentStatusEnum: int implements StatusTypeContract
{
    case NEW = 0;
    case ONLINE = 1;
    case OFFLINE = 2;
    case DRAFT = 3;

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
            'draft' => self::DRAFT,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::NEW => 'new',
            self::ONLINE => 'online',
            self::OFFLINE => 'offline',
            self::DRAFT => 'draft',
            default => throw new InvalidArgumentException(),
        };
    }
}
