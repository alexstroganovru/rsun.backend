<?php

declare(strict_types=1);

namespace Shop\Order\Module\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Enums\OrderStatusEnum;

final class OrderCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(Order $order)
    {
        $order->statusList()->create([OrderDictionary::FIELD_STATUS => OrderStatusEnum::default()]);
    }
}
