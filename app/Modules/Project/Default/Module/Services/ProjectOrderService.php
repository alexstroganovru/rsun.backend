<?php

declare(strict_types=1);

namespace Project\Default\Module\Services;

use Project\Default\Module\Entities\Project;
use Project\Default\Module\Repositories\Contracts\ProjectRepositoryContract;
use Project\Default\Module\Services\Contracts\ProjectOrderServiceContract;
use Shop\Order\Module\Entities\Order;
use Shop\Order\Module\Services\Contracts\OrderServiceContract;
use Shop\Order\Module\Services\OrderManager;

class ProjectOrderService extends AbstractService implements ProjectOrderServiceContract
{
    private OrderServiceContract $service;

    public function __construct(
        private readonly Project $project,
        Order $order,

        private readonly ProjectRepositoryContract $repository
    ) {
        $this->service = OrderManager::service($order);
    }

    public function get(): Order
    {
        return $this->service->get();
    }
}
