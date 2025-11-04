<?php

declare(strict_types=1);

namespace Http\Project\Module\Services;

use Http\Project\Module\Http\Responses\Order\OrderResponse;
use Http\Project\Module\Services\Contracts\ProjectOrderHttpServiceContract;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Services\Contracts\ProjectOrderServiceContract;
use Shop\Order\Module\Entities\Order;

class ProjectOrderHttpService extends AbstractService implements ProjectOrderHttpServiceContract
{
    public function __construct(
        private readonly Project $project,
        private readonly ProjectOrderServiceContract $service,
    ) {}

    public function get(): Order
    {
        return $this->service->get();
    }

    public function getData(): OrderResponse
    {
        return OrderResponse::fromEntity($this->get());
    }
}
