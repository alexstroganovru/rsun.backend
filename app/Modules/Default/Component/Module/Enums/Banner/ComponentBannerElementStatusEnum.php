<?php

declare(strict_types=1);

namespace Default\Component\Module\Enums\Banner;

use App\Enums\Contracts\StatusTypeContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="ComponentBannerElementStatusEnum",
 *     type="int",
 *     description="The status of the banner element component",
 *     enum={"online", "offline"},
 *     default="online"
 * )
 */
enum ComponentBannerElementStatusEnum: int implements StatusTypeContract
{
    case ONLINE = 0;
    case OFFLINE = 1;

    public static function default(): self
    {
        return self::ONLINE;
    }

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'online' => self::ONLINE,
            'offline' => self::OFFLINE,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::ONLINE => 'online',
            self::OFFLINE => 'offline',
            default => throw new InvalidArgumentException(),
        };
    }
}
