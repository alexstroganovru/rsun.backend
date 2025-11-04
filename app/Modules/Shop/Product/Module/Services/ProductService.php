<?php

declare(strict_types=1);

namespace Shop\Product\Module\Services;

use Shop\Product\Module\Actions\ChangeStatusProductAction;
use Shop\Product\Module\Actions\DeleteProductAction;
use Shop\Product\Module\Actions\UpdateProductAction;
use Shop\Product\Module\Data\Product\ChangeStatusProductData;
use Shop\Product\Module\Data\Product\UpdateProductData;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Repositories\Contracts\ProductRepositoryContract;
use Shop\Product\Module\Services\Contracts\Media\ProductMediaServiceContract;
use Shop\Product\Module\Services\Contracts\ProductServiceContract;
use Shop\Product\Module\Services\Media\ProductMediaService;

final class ProductService extends AbstractService implements ProductServiceContract
{
    private Product $product;

    public function __construct(
        Product $product,
        private readonly ProductRepositoryContract $repository,
    ) {
        $this->set($product);
    }

    public function get(): Product
    {
        return $this->product;
    }

    public function set(Product $product): self
    {
        $this->product = $this->repository->load($product);

        return $this;
    }

    public function refresh(): self
    {
        $this->product = $this->repository->fresh($this->product);

        return $this;
    }

    public function update(UpdateProductData $data, bool $refresh = false): self
    {
        (new UpdateProductAction($this->product, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function delete(): void
    {
        (new DeleteProductAction($this->product))->handle();
    }

    public function changeStatus(ChangeStatusProductData $data, bool $refresh = false): self
    {
        (new ChangeStatusProductAction($this->product, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function media(): ProductMediaServiceContract
    {
        return new ProductMediaService($this->product);
    }
}
