<?php

declare(strict_types=1);

namespace Default\Component\Module\Enums\Slider;

use App\Data\Contracts\LogDataContract;
use App\Enums\Contracts\LogTypeContract;
use Default\Component\Module\Data\Slider\Log\ChangeStatusComponentSliderSlideLogData;
use Default\Component\Module\Data\Slider\Log\UpdateComponentSliderLogData;
use Default\Component\Module\Data\Slider\Log\UpdateComponentSliderSlideLogData;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="ComponentSliderLogTypeEnum",
 *     type="int",
 *     description="The component slider type log",
 *     enum={
 *          "new", "update", "delete",
 *          "slide-new", "slide-update", "slide-delete", "slide-change-status"
 *     },
 *     default="new"
 * )
 */
enum ComponentSliderLogTypeEnum: int implements LogTypeContract
{
    case NEW = 0;
    case UPDATE = 1;
    case DELETE = 2;

    case SLIDE_NEW = 3;
    case SLIDE_UPDATE = 4;
    case SLIDE_DELETE = 5;
    case SLIDE_CHANGE_STATUS = 6;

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

            'slide-new' => self::SLIDE_NEW,
            'slide-update' => self::SLIDE_UPDATE,
            'slide-delete' => self::SLIDE_DELETE,
            'slide-change-status' => self::SLIDE_CHANGE_STATUS,

            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::NEW => 'new',
            self::UPDATE => 'update',
            self::DELETE => 'delete',

            self::SLIDE_NEW => 'slide-new',
            self::SLIDE_UPDATE => 'slide-update',
            self::SLIDE_DELETE => 'slide-delete',
            self::SLIDE_CHANGE_STATUS => 'slide-change-status',

            default => throw new InvalidArgumentException(),
        };
    }

    public function getData(array $attribute = []): array|LogDataContract
    {
        return match ($this) {
            self::UPDATE => UpdateComponentSliderLogData::from($attribute),

            self::SLIDE_UPDATE => UpdateComponentSliderSlideLogData::from($attribute),
            self::SLIDE_CHANGE_STATUS => ChangeStatusComponentSliderSlideLogData::from($attribute),

            default => $attribute,
        };
    }
}
