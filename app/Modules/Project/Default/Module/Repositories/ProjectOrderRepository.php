<?php

declare(strict_types=1);

namespace Project\Default\Module\Repositories;

use DB;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Exceptions\Entity\Order\OrderNotAttachToProject;
use Project\Default\Module\Exceptions\Entity\Order\ProjectOrderNotFound;
use Project\Default\Module\Repositories\Contracts\ProjectOrderRepositoryContract;
use Shop\Order\Module\Entities\Order;
use Throwable;

final readonly class ProjectOrderRepository extends AbstractRepository implements ProjectOrderRepositoryContract
{
    public function findById(Project $project, string $orderId): Order
    {
        return $project->orderList()->whereKey($orderId)->first() ?? throw new ProjectOrderNotFound();
    }

    public function attachToProject(Project $project, Order $order): void
    {
        try {
            DB::transaction(static fn () => $project->orderList()->attach($order));
        } catch (Throwable $e) {
            report($e);
            throw new OrderNotAttachToProject();
        }
    }
}
