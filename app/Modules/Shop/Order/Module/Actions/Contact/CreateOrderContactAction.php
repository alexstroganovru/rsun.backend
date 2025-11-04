<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Contact;

use Shop\Order\Module\Data\Order\Contact\CreateOrderContactData;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderContact;
use Shop\Order\Module\Exceptions\Rule\OrderContact\OrderContactAlreadyExists;

final class CreateOrderContactAction extends AbstractOrderContactAction
{
    public function __construct(
        public Order $order,
        public CreateOrderContactData $data
    ) {
        parent::__construct($order);
    }

    public function handle(): OrderContact
    {
        $this->validate();

        return $this->repository->contact()->create($this->order, $this->data);
    }

    public function validate(): void
    {
        parent::validate();

        $this->repository->contact()->exists($this->order) && throw new OrderContactAlreadyExists();
    }
}
