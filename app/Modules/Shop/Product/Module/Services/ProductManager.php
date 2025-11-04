<?php

declare(strict_types=1);

namespace Shop\Product\Module\Services;

use Shop\Product\Module\Actions\CreateProductAction;
use Shop\Product\Module\Data\Product\CreateProductData;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Repositories\Contracts\ProductRepositoryContract;
use Shop\Product\Module\Repositories\ProductRepository;
use Shop\Product\Module\Services\Contracts\ProductServiceContract;

final class ProductManager
{
    public static function byNew(CreateProductData $data): ProductServiceContract
    {
        return self::service((new CreateProductAction($data))->handle());
    }

    // ---

    public static function service(Product $product): ProductServiceContract
    {
        return self::factory()
            ->withModel($product)
            ->make();
    }

    public static function repository(): ProductRepositoryContract
    {
        return new ProductRepository();
        // return app()->make(ProductRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): ProductServiceFactory
    {
        return new ProductServiceFactory();
    }
}
