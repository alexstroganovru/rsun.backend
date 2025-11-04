<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions;

use Shop\Order\Module\Data\Order\ChangeStatusOrderData;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Enums\OrderStatusEnum;
use Shop\Order\Module\Exceptions\Entity\Order\OrderNotChangeStatus;

final class ChangeStatusOrderAction extends AbstractOrderAction
{
    public function __construct(
        public Order $order,
        public ChangeStatusOrderData $data
    ) {
        parent::__construct($order);
    }

    public function handle(): void
    {
        if ($this->order->{OrderDictionary::FIELD_STATUS} === $this->data->status) {
            return;
        }

        $this->validate();

        match ($this->data->status) {
            OrderStatusEnum::NEW => throw new OrderNotChangeStatus('The order cannot change the status to NEW'),
            // TODO: добавить обработку статусов
            default => $this->repository->changeStatus($this->order, $this->data)
        };
    }

    public function validate(): void
    {
        parent::validate();

        match ($this->order->{OrderDictionary::FIELD_STATUS}) {
            // TODO: добавить обработку статусов
            default => null
        };
    }
}
