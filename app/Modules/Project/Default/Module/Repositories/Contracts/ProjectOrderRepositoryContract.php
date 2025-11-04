<?php

declare(strict_types=1);

namespace Project\Default\Module\Repositories\Contracts;

use Project\Default\Module\Entities\Project;
use Shop\Order\Module\Entities\Order;

interface ProjectOrderRepositoryContract
{
    public function findById(Project $project, string $orderId): Order;

    public function attachToProject(Project $project, Order $order): void;
}
