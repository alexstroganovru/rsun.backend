<?php

declare(strict_types=1);

namespace Default\Company\Module\Enums;

use App\Data\Contracts\LogDataContract;
use App\Enums\Contracts\LogTypeContract;
use Default\Company\Module\Data\Company\Log\ChangeStatusCompanyLogData;
use Default\Company\Module\Data\Company\Log\UpdateCompanyLogData;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="CompanyLogTypeEnum",
 *     type="int",
 *     description="The type log of the company",
 *     enum={"new", "update", "delete", "change-status"},
 *     default="new"
 * )
 */
enum CompanyLogTypeEnum: int implements LogTypeContract
{
    case NEW = 0;
    case UPDATE = 1;
    case DELETE = 2;
    case CHANGE_STATUS = 3;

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
            'change-status' => self::CHANGE_STATUS,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::NEW => 'new',
            self::UPDATE => 'update',
            self::DELETE => 'delete',
            self::CHANGE_STATUS => 'change-status',
            default => throw new InvalidArgumentException(),
        };
    }

    public function getData(array $attribute = []): array|LogDataContract
    {
        return match ($this) {
            self::UPDATE => UpdateCompanyLogData::from($attribute),
            self::CHANGE_STATUS => ChangeStatusCompanyLogData::from($attribute),
            default => $attribute,
        };
    }
}
