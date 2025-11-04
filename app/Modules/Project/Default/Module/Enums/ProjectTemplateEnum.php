<?php

declare(strict_types=1);

namespace Project\Default\Module\Enums;

use App\Enums\Contracts\StatusTypeContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="ProjectTemplateEnum",
 *     type="int",
 *     description="The template of the project",
 *     enum={"default", "ximiia"},
 *     default="new"
 * )
 */
enum ProjectTemplateEnum: int implements StatusTypeContract
{
    case DEFAULT = 0;
    case XIMIIA = 1;

    public static function default(): self
    {
        return self::DEFAULT;
    }

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'default' => self::DEFAULT,
            'ximiia' => self::XIMIIA,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::DEFAULT => 'default',
            self::XIMIIA => 'ximiia',
            default => throw new InvalidArgumentException(),
        };
    }
}
