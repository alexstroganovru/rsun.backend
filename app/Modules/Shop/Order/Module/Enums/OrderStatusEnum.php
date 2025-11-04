<?php

declare(strict_types=1);

namespace Shop\Order\Module\Enums;

use App\Enums\Contracts\StatusTypeContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *     schema="OrderStatusEnum",
 *     type="int",
 *     description="The status of the order",
 *     enum={"new", "online", "offline", "finish"},
 *     default="new"
 * )
 */
enum OrderStatusEnum: int implements StatusTypeContract
{
    case NEW = 0;
    case ONLINE = 1;
    case OFFLINE = 2;

    case FINISH = 99;

    public static function default(): self
    {
        return self::NEW;
    }

    // ---

    public static function disableChange(): array
    {
        return [self::FINISH];
    }

    public static function checkDisableChangeContact(self $status): bool
    {
        return in_array($status, self::disableChangeContact(), true);
    }

    public static function disableChangeContact(): array
    {
        return self::disableChange();
    }

    public static function checkDisableChangeProductList(self $status): bool
    {
        return in_array($status, self::disableChangeProductList(), true);
    }

    public static function disableChangeProductList(): array
    {
        return self::disableChange();
    }

    public static function checkDisableChangeCouponList(self $status): bool
    {
        return in_array($status, self::disableChangeCouponList(), true);
    }

    public static function disableChangeCouponList(): array
    {
        return self::disableChange();
    }

    public static function checkDisableChangeDiscountList(self $status): bool
    {
        return in_array($status, self::disableChangeDiscountList(), true);
    }

    public static function disableChangeDiscountList(): array
    {
        return self::disableChange();
    }

    public static function checkDisableChangeInvoiceList(self $status): bool
    {
        return in_array($status, self::disableChangeInvoiceList(), true);
    }

    public static function disableChangeInvoiceList(): array
    {
        return self::disableChange();
    }

    // ---

    public static function fromSlug(string $slug): self
    {
        return match ($slug) {
            'new' => self::NEW,

            'online' => self::ONLINE,
            'offline' => self::OFFLINE,

            'finish' => self::FINISH,

            default => throw new InvalidArgumentException(),
        };
    }

    public function getSlug(): string
    {
        return match ($this) {
            self::NEW => 'new',

            self::ONLINE => 'online',
            self::OFFLINE => 'offline',

            self::FINISH => 'finish',

            default => throw new InvalidArgumentException(),
        };
    }
}
