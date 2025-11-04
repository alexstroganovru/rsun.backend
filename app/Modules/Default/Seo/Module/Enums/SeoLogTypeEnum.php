<?php

declare(strict_types=1);

namespace Default\Seo\Module\Enums;

use App\Data\Contracts\LogDataContract;
use App\Enums\Contracts\LogTypeContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="SeoLogTypeEnum",
 *     type="int",
 *     description="The type log of the seo",
 *     enum={"new", "update"},
 *     default="new"
 * )
 */
enum SeoLogTypeEnum: int implements LogTypeContract
{
    case NEW = 0;
    case UPDATE = 1;

    public static function default(): self
    {
        return self::NEW;
    }

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'new' => self::NEW,
            'update' => self::UPDATE,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::NEW => 'new',
            self::UPDATE => 'update',
            default => throw new InvalidArgumentException(),
        };
    }

    public function getData(array $attribute = []): array|LogDataContract
    {
        return match ($this) {
            default => $attribute,
        };
    }
}
