<?php

declare(strict_types=1);

namespace App\Enums;

use App\Enums\Contracts\EnumWithDefaultContract;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="LanguageEnum",
 *     type="int",
 *     description="The language of the project",
 *     enum={"ru", "en"},
 *     default="ru"
 * )
 */
enum LanguageEnum: int implements EnumWithDefaultContract
{
    case EN = 0;
    case RU = 1;

    public static function default(): self
    {
        return self::RU;
    }

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'ru' => self::RU,
            default => self::EN,
        };
    }

    public static function getLocals(): array
    {
        return collect(self::cases())
            ->mapWithKeys(static fn (self $case): array => [$case->getLocale() => $case->getLabel()])
            ->toArray();
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::RU => 'ru',
            default => 'en',
        };
    }

    public function getLocale(): string
    {
        return $this->getSlug();
    }

    public function getLabel(): string
    {
        return match ($this) {
            self::RU => 'Русский',
            default => 'English',
        };
    }
}
