<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Providers;

use App\Providers\AbstractBindServiceProvider;
use Payment\Invoice\Module\Repositories\Contracts\InvoiceItemRepositoryContract;
use Payment\Invoice\Module\Repositories\Contracts\InvoiceRepositoryContract;
use Payment\Invoice\Module\Repositories\InvoiceItemRepository;
use Payment\Invoice\Module\Repositories\InvoiceRepository;
use Payment\Invoice\Module\Services\Contracts\InvoiceItemServiceContract;
use Payment\Invoice\Module\Services\Contracts\InvoiceServiceContract;
use Payment\Invoice\Module\Services\InvoiceItemService;
use Payment\Invoice\Module\Services\InvoiceService;

final class BindServiceProvider extends AbstractBindServiceProvider
{
    protected function repositories(): void
    {
        $this->app->bind(InvoiceItemRepositoryContract::class, InvoiceItemRepository::class);
        $this->app->bind(InvoiceRepositoryContract::class, InvoiceRepository::class);
    }

    protected function services(): void
    {
        $this->app->bind(InvoiceItemServiceContract::class, InvoiceItemService::class);
        $this->app->bind(InvoiceServiceContract::class, InvoiceService::class);
    }
}
