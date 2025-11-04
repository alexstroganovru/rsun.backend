<?php

declare(strict_types=1);

namespace Shop\Order\Module\Actions;

use DB;
use Shop\Order\Module\Data\Order\CreateOrderData;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Services\Contracts\OrderServiceContract;
use Shop\Order\Module\Services\OrderManager;

final class CreateOrderAction extends AbstractAction
{
    private OrderServiceContract $service;

    public function __construct(public CreateOrderData $data)
    {
        parent::__construct();
    }

    public function handle(): Order
    {
        return DB::transaction(function (): Order {
            $this->service = OrderManager::service($this->repository->create($this->data));

            $this->data->contact && $this->service->createContact($this->data->contact);

            $this->data->invoice && $this->service->createInvoice($this->data->invoice);

            return $this->service->get();
        });
    }
}
