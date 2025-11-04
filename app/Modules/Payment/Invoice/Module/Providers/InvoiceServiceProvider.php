<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Entities\InvoiceItem;

class InvoiceServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'Invoice';

    protected string $nameLower = Invoice::MORPH_ALIAS;

    protected array $morphMap = [Invoice::class, InvoiceItem::class];

    protected bool $hasMigrations = true;

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
