<?php

declare(strict_types=1);

namespace Shop\Order\Module\Repositories;

use DB;
use Shop\Order\Module\Data\Order\Contact\CreateOrderContactData;
use Shop\Order\Module\Data\Order\Contact\UpdateOrderContactData;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Entities\OrderContact;
use Shop\Order\Module\Exceptions\Entity\OrderContact\OrderContactNotCreated;
use Shop\Order\Module\Exceptions\Entity\OrderContact\OrderContactNotUpdated;
use Shop\Order\Module\Repositories\Contracts\OrderContactRepositoryContract;
use Throwable;

final readonly class OrderContactRepository extends AbstractRepository implements OrderContactRepositoryContract
{
    private array $defaultRelationships;

    public function __construct()
    {
        $this->defaultRelationships = [OrderDictionary::RELATIONSHIP_ORDER_CONTACT];
    }

    public function exists(Order $order): bool
    {
        return $order->contact()->exists();
    }

    public function first(Order $order): ?OrderContact
    {
        return $order->contact()->first();
    }

    public function fresh(Order $order): OrderContact
    {
        $load = [];

        foreach ($this->defaultRelationships as $relationship) {
            $order->relationLoaded($relationship) && $load[] = $relationship;
        }

        ! blank($load) && $order->load($load);

        return $order->contact;
    }

    public function load(Order $order, string|array $relationship = []): Order
    {
        if (is_string($relationship)) {
            $relationship = ! str_contains($relationship, ',') ? [$relationship] : explode(',', $relationship);
        }

        $relationship = array_map(static fn (string $element) => mb_trim($element), $relationship);

        $order->load(array_unique(array_merge($relationship, $this->defaultRelationships)));

        return $order;
    }

    public function create(Order $order, CreateOrderContactData $data): OrderContact
    {
        try {
            return DB::transaction(static fn (): OrderContact => $order->contact()->create($data->toArray()));
        } catch (Throwable $e) {
            report($e);
            throw new OrderContactNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(Order $order, UpdateOrderContactData $data): void
    {
        try {
            DB::transaction(static fn () => $order->contact()->update($data->toArray()));
        } catch (Throwable $e) {
            report($e);
            throw new OrderContactNotUpdated($e->getMessage(), previous: $e);
        }
    }
}
