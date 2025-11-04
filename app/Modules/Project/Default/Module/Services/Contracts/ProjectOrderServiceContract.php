<?php

declare(strict_types=1);

namespace Project\Default\Module\Services\Contracts;

use Shop\Order\Module\Entities\Order;

interface ProjectOrderServiceContract
{
    public function get(): Order;
}
