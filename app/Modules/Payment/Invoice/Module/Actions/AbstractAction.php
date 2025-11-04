<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Actions;

use App\Actions\AbstractAction as BaseAction;
use Payment\Invoice\Module\Repositories\Contracts\InvoiceRepositoryContract;
use Payment\Invoice\Module\Services\InvoiceManager;

abstract class AbstractAction extends BaseAction
{
    protected readonly InvoiceRepositoryContract $repository;

    public function __construct()
    {
        $this->repository = InvoiceManager::repository();
    }
}
