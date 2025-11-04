<?php

declare(strict_types=1);

namespace Shop\Order\Module\Entities;

use App\Models\AbstractStatusModel;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Enums\OrderStatusEnum;

/**
 * @mixin IdeHelperOrderStatus
 */
class OrderStatus extends AbstractStatusModel
{
    protected $table = OrderDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [OrderDictionary::FIELD_STATUS => OrderStatusEnum::class];
    }
}
