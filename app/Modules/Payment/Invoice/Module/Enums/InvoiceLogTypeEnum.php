<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Enums;

use App\Data\Contracts\LogDataContract;
use App\Enums\Contracts\LogTypeContract;
use InvalidArgumentException;
use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Data\Invoice\Log\ChangeStatusInvoiceLogData;
use Payment\Invoice\Module\Data\Invoice\Log\ClearInvoiceItemListLogData;
use Payment\Invoice\Module\Data\Invoice\Log\DeleteInvoiceItemListLogData;
use Payment\Invoice\Module\Data\Invoice\Log\DeleteInvoiceItemLogData;
use Payment\Invoice\Module\Data\Invoice\Log\UpdateInvoiceItemLogData;
use Payment\Invoice\Module\Data\Invoice\Log\UpdateInvoiceLogData;

/**
 * @OA\Schema(
 *     schema="InvoiceLogTypeEnum",
 *     type="int",
 *     description="The type log of the invoice",
 *     enum={"new", "update", "delete", "change-status"},
 *     default="new"
 * )
 */
enum InvoiceLogTypeEnum: int implements LogTypeContract
{
    case NEW = 0;
    case UPDATE = 1;
    case DELETE = 2;
    case CHANGE_STATUS = 3;

    case ITEM_NEW = 10;
    case ITEM_UPDATE = 11;
    case ITEM_DELETE = 12;
    case ITEM_LIST_DELETE = 13;
    case ITEM_LIST_CLEAR = 14;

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

            'item-new' => self::ITEM_NEW,
            'item-update' => self::ITEM_UPDATE,
            'item-delete' => self::ITEM_DELETE,
            'item_list-delete' => self::ITEM_LIST_DELETE,
            'item_list-clear' => self::ITEM_LIST_CLEAR,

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

            self::ITEM_NEW => 'item-new',
            self::ITEM_UPDATE => 'item-update',
            self::ITEM_DELETE => 'item-delete',
            self::ITEM_LIST_DELETE => 'item_list-delete',
            self::ITEM_LIST_CLEAR => 'item_list-clear',

            default => throw new InvalidArgumentException(),
        };
    }

    public function getData(array $attribute = []): array|LogDataContract
    {
        return match ($this) {
            self::UPDATE => UpdateInvoiceLogData::from($attribute),
            self::CHANGE_STATUS => ChangeStatusInvoiceLogData::from($attribute),

            self::ITEM_UPDATE => UpdateInvoiceItemLogData::from($attribute),
            self::ITEM_DELETE => DeleteInvoiceItemLogData::from($attribute),
            self::ITEM_LIST_DELETE => DeleteInvoiceItemListLogData::from($attribute),
            self::ITEM_LIST_CLEAR => ClearInvoiceItemListLogData::from($attribute),

            default => $attribute,
        };
    }
}
