<?php

declare(strict_types=1);

namespace Http\Project\Module\Services\Contracts;

use Http\Project\Module\Http\Responses\Order\OrderResponse;
use Shop\Order\Module\Entities\Order;

interface ProjectOrderHttpServiceContract
{
    public function get(): Order;

    public function getData(): OrderResponse;
}
