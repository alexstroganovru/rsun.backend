<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Enums;

use App\Enums\Contracts\StatusTypeContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="InvoiceStatusEnum",
 *     type="int",
 *     description="The status of the invoice",
 *     enum={"new", "process", "error", "not-paid", "paid"},
 *     default="new"
 * )
 */
enum InvoiceStatusEnum: int implements StatusTypeContract
{
    case NEW = 0;
    case PROCESS = 1;
    case ERROR = 2;
    case NOT_PAID = 3;
    case PAID = 4;

    public static function default(): self
    {
        return self::NEW;
    }

    // ---

    public static function checkDisableChange(self $status): bool
    {
        return in_array($status, self::disableChange(), true);
    }

    public static function availableChange(): array
    {
        return [self::NEW, self::ERROR, self::NOT_PAID];
    }

    public static function disableChange(): array
    {
        return array_filter(
            self::cases(),
            static fn (self $case) => ! in_array($case, self::availableChange(), true)
        );
    }

    public static function checkDisableDelete(self $status): bool
    {
        return in_array($status, self::disableDelete(), true);
    }

    public static function availableDelete(): array
    {
        return self::availableChange();
    }

    public static function disableDelete(): array
    {
        return array_filter(
            self::cases(),
            static fn (self $case) => ! in_array($case, self::availableDelete(), true)
        );
    }

    // ---

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'new' => self::NEW,
            'process' => self::PROCESS,
            'error' => self::ERROR,
            'not-paid' => self::NOT_PAID,
            'paid' => self::PAID,
            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::NEW => 'new',
            self::PROCESS => 'process',
            self::ERROR => 'error',
            self::NOT_PAID => 'not-paid',
            self::PAID => 'paid',
            default => throw new InvalidArgumentException(),
        };
    }
}
