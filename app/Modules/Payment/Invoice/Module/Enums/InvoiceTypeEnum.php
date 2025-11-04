<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Enums;

use App\Enums\Contracts\EnumWithDefaultContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="InvoiceTypeEnum",
 *     type="int",
 *     description="The type of the invoice",
 *     enum={"cash"}
 * )
 */
enum InvoiceTypeEnum: int implements EnumWithDefaultContract
{
    case CASH = 0;

    public static function default(): EnumWithDefaultContract
    {
        return self::CASH;
    }

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'cash' => self::CASH,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::CASH => 'cash',
            default => throw new InvalidArgumentException(),
        };
    }
}
