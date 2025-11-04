<?php

declare(strict_types=1);

namespace Default\Component\Module\Enums\Banner;

use App\Data\Contracts\LogDataContract;
use App\Enums\Contracts\LogTypeContract;
use Default\Component\Module\Data\Banner\Log\UpdateComponentBannerLogData;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="ComponentBannerLogTypeEnum",
 *     type="int",
 *     description="The component banner type log",
 *     enum={"new", "update", "delete"},
 *     default="new"
 * )
 */
enum ComponentBannerLogTypeEnum: int implements LogTypeContract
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
            self::UPDATE => UpdateComponentBannerLogData::from($attribute),
            default => $attribute,
        };
    }
}
