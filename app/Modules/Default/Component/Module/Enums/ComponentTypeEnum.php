<?php

declare(strict_types=1);

namespace Default\Component\Module\Enums;

use App\Enums\Contracts\EnumContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="ComponentTypeEnum",
 *     type="int",
 *     description="The type log of the component",
 *     enum={
 *         "multi",
 *         "subpage",
 *         "text",
 *         "category",
 *         "slider"
 *     },
 * )
 */
enum ComponentTypeEnum: int implements EnumContract
{
    case MULTI = 0;

    case SUBPAGE = 1;
    case TEXT = 2;
    case BANNER = 3;

    case CATEGORY = 4;

    case SLIDER = 5;

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'multi' => self::MULTI,

            'subpage' => self::SUBPAGE,
            'text' => self::TEXT,
            'banner' => self::BANNER,

            'category' => self::CATEGORY,

            'slider' => self::SLIDER,

            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::MULTI => 'multi',

            self::SUBPAGE => 'subpage',
            self::TEXT => 'text',
            self::BANNER => 'banner',

            self::CATEGORY => 'category',

            self::SLIDER => 'slider',

            default => throw new InvalidArgumentException(),
        };
    }
}
