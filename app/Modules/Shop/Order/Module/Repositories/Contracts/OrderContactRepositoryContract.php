<?php

declare(strict_types=1);

namespace Shop\Order\Module\Repositories\Contracts;

use Shop\Order\Module\Data\Order\Contact\CreateOrderContactData;
use Shop\Order\Module\Data\Order\Contact\UpdateOrderContactData;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderContact;

interface OrderContactRepositoryContract
{
    public function exists(Order $order): bool;

    public function first(Order $order): ?OrderContact;

    public function fresh(Order $order): OrderContact;

    public function load(Order $order, string|array $relationship = []): Order;

    public function create(Order $order, CreateOrderContactData $data): OrderContact;

    public function update(Order $order, UpdateOrderContactData $data): void;
}
