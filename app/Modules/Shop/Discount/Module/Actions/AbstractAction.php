<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Shop\Discount\Module\Repositories\Contracts\DiscountRepositoryContract;
use Shop\Discount\Module\Services\DiscountManager;

abstract class AbstractAction extends BaseAction
{
    protected readonly DiscountRepositoryContract $repository;

    public function __construct()
    {
        $this->repository = DiscountManager::repository();
    }
}
