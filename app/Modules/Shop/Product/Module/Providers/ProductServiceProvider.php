<?php

declare(strict_types=1);

namespace Shop\Product\Module\Providers;

use App\Providers\AbstractModuleServiceProvider;
use Shop\Product\Module\Entities\Flag\ProductFlag;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Entities\Specification\ProductSpecification;
use Shop\Product\Module\Entities\Specification\ProductSpecificationValue;

class ProductServiceProvider extends AbstractModuleServiceProvider
{
    protected string $name = 'Product';

    protected string $nameLower = Product::MORPH_ALIAS;

    protected array $morphMap = [
        Product::class,
        ProductFlag::class,

        ProductSpecification::class,
        ProductSpecificationValue::class,
    ];

    protected bool $hasMigrations = true;

    public function register(): void
    {
        $this->app->register(BindServiceProvider::class);
    }
}
