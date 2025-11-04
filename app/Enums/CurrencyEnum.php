<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Contracts\EnumWithDefaultContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="CurrencyEnum",
 *     type="int",
 *     description="The currency of the project",
 *     enum={"rub", "usd"},
 *     default="rub"
 * )
 */
enum CurrencyEnum: int implements EnumWithDefaultContract
{
    case RUB = 0;
    case USD = 1;
    case EUR = 2;

    public static function default(): self
    {
        return self::RUB;
    }

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'руб', 'rub' => self::RUB,
            'usd' => self::USD,
            'eur' => self::EUR,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::RUB => 'rub',
            self::USD => 'usd',
            self::EUR => 'eur',
            default => throw new InvalidArgumentException(),
        };
    }
}
