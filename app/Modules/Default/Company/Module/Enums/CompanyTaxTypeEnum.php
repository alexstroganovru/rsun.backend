<?php

declare(strict_types=1);

namespace Default\Company\Module\Enums;

use App\Enums\Contracts\EnumWithDefaultContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="CompanyTaxTypeEnum",
 *     type="int",
 *     description="The tax type of the company",
 *     enum={"none", "osno", "usn", "patent", "eshn", "npd"},
 * )
 */
enum CompanyTaxTypeEnum: int implements EnumWithDefaultContract
{
    case NONE = 0;
    case OSNO = 1;
    case USN = 2;
    case PATENT = 3;
    case ESHN = 4;
    case NPD = 5;

    public static function default(): EnumWithDefaultContract
    {
        return self::NONE;
    }

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'none' => self::NONE,
            'osno' => self::OSNO,
            'usn' => self::USN,
            'patent' => self::PATENT,
            'eshn' => self::ESHN,
            'npd' => self::NPD,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::NONE => 'none',
            self::OSNO => 'osno',
            self::USN => 'usn',
            self::PATENT => 'patent',
            self::ESHN => 'eshn',
            self::NPD => 'npd',
            default => throw new InvalidArgumentException(),
        };
    }
}
