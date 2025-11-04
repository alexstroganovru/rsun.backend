<?php

declare(strict_types=1);

namespace Project\Default\Module\Actions\Order;

use DB;
use Project\Default\Module\Actions\Project\AbstractProjectAction;
use Project\Default\Module\Data\Order\CreateProjectOrderByBasketData;
use Project\Default\Module\Entities\Project;
use Shop\Basket\Module\Entities\Basket;
use Shop\Order\Module\Data\Order\Contact\CreateOrderContactData;
use Shop\Order\Module\Data\Order\CreateOrderByBasketData;
use Shop\Order\Module\Data\Order\Invoice\CreateOrderInvoiceData;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Services\OrderManager;

final class CreateProjectOrderByBasketAction extends AbstractProjectAction
{
    public function __construct(
        public Project $project,
        public Basket $basket,
        public CreateProjectOrderByBasketData $data,
    ) {
        parent::__construct($project);
    }

    public function handle(): Order
    {
        $this->validate();

        $basket = $this->repository->basket()->findById($this->project, $this->basket->getKey());

        return DB::transaction(function () use ($basket): Order {
            $service = OrderManager::byBasket($basket, CreateOrderByBasketData::from([
                'contact' => CreateOrderContactData::from([
                    ...$this->data->contact->toArray(),
                    'data' => $this->data->toArray(),
                ]),
                'invoice' => CreateOrderInvoiceData::from($this->data->invoice),
            ]));

            // TODO: создать/найти пользователя и компанию и привязать к заказу

            $this->repository->order()->attachToProject($this->project, $service->get());

            return $service->get();
        });
    }
}
