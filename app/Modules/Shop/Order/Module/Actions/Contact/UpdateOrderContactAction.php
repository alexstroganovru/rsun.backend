<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions\Contact;

use Shop\Order\Module\Data\Order\Contact\UpdateOrderContactData;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Exceptions\Entity\OrderContact\OrderContactNotFound;

final class UpdateOrderContactAction extends AbstractOrderContactAction
{
    public function __construct(
        public Order $order,
        public UpdateOrderContactData $data
    ) {
        parent::__construct($order);
    }

    public function handle(): void
    {
        $this->validate();

        $this->repository->contact()->update($this->order, $this->data);
    }

    public function validate(): void
    {
        parent::validate();

        ! $this->repository->contact()->exists($this->order) && throw new OrderContactNotFound();
    }
}
