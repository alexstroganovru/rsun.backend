<?php

declare(strict_types=1);

namespace Shop\Order\Module\Enums;

use App\Data\Contracts\LogDataContract;
use App\Enums\Contracts\LogTypeContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="OrderLogTypeEnum",
 *     type="int",
 *     description="The type log of the order",
 *     enum={"new"},
 *     default="new"
 * )
 */
enum OrderLogTypeEnum: int implements LogTypeContract
{
    case NEW = 0;

    public static function default(): self
    {
        return self::NEW;
    }

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'new' => self::NEW,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::NEW => 'new',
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
