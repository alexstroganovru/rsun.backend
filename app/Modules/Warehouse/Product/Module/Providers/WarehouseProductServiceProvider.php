<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use Warehouse\Product\Module\Entities\WarehouseProduct;

class WarehouseProductServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'WarehouseProduct';

    protected string $nameLower = WarehouseProduct::MORPH_ALIAS;

    protected array $morphMap = [WarehouseProduct::class];

    protected bool $hasMigrations = true;

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
