<?php

declare(strict_types=1);

namespace Default\Component\Module\Enums;

use App\Enums\Contracts\StatusTypeContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="ComponentGroupStatusEnum",
 *     type="int",
 *     description="The status of the component group",
 *     enum={"online", "offline","draft"},
 *     default="online"
 * )
 */
enum ComponentGroupStatusEnum: int implements StatusTypeContract
{
    case ONLINE = 0;
    case OFFLINE = 1;
    case DRAFT = 2;

    public static function default(): self
    {
        return self::ONLINE;
    }

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'online' => self::ONLINE,
            'offline' => self::OFFLINE,
            'draft' => self::DRAFT,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::ONLINE => 'online',
            self::OFFLINE => 'offline',
            self::DRAFT => 'draft',
            default => throw new InvalidArgumentException(),
        };
    }
}
