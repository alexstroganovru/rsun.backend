<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Contracts\EnumContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="PlatformEnum",
 *     type="int",
 *     description="The platform of the project",
 *     enum={"web", "ios", "android", "telegram"}
 * )
 */
enum PlatformEnum: int implements EnumContract
{
    case WEB = 0;
    case IOS = 1;
    case ANDROID = 2;
    case TELEGRAM = 3;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'web' => self::WEB,

            'ios' => self::IOS,
            'android' => self::ANDROID,

            'telegram' => self::TELEGRAM,

            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::WEB => 'web',

            self::IOS => 'ios',
            self::ANDROID => 'android',

            self::TELEGRAM => 'telegram',

            default => throw new InvalidArgumentException(),
        };
    }
}
