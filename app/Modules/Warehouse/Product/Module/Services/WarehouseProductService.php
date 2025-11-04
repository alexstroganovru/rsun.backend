<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Services;

use Warehouse\Default\Module\Entities\Warehouse;
use Warehouse\Product\Module\Actions\ChangeStatusWarehouseProductAction;
use Warehouse\Product\Module\Actions\DeleteWarehouseProductAction;
use Warehouse\Product\Module\Actions\UpdateWarehouseProductAction;
use Warehouse\Product\Module\Data\WarehouseProduct\ChangeStatusWarehouseProductData;
use Warehouse\Product\Module\Data\WarehouseProduct\UpdateWarehouseProductData;
use Warehouse\Product\Module\Entities\WarehouseProduct;
use Warehouse\Product\Module\Exceptions\Entity\WarehouseProduct\WarehouseProductNotFoundInWarehouse;
use Warehouse\Product\Module\Repositories\Contracts\WarehouseProductRepositoryContract;
use Warehouse\Product\Module\Services\Contracts\WarehouseProductServiceContract;

final class WarehouseProductService extends AbstractService implements WarehouseProductServiceContract
{
    private WarehouseProduct $warehouseProduct;

    public function __construct(
        private readonly Warehouse $warehouse,
        WarehouseProduct $warehouseProduct,
        private readonly WarehouseProductRepositoryContract $repository,
    ) {
        $this->set($warehouseProduct);
    }

    public function get(): WarehouseProduct
    {
        return $this->warehouseProduct;
    }

    public function set(WarehouseProduct $warehouseProduct): self
    {
        $warehouseProduct->getWarehouseId() !== $this->warehouse->getKey() &&
        throw new WarehouseProductNotFoundInWarehouse();

        $this->warehouseProduct = $this->repository->load($this->warehouse, $warehouseProduct);

        return $this;
    }

    public function refresh(): self
    {
        $this->warehouseProduct = $this->repository->fresh($this->warehouse, $this->warehouseProduct);

        return $this;
    }

    public function update(UpdateWarehouseProductData $data, bool $refresh = false): self
    {
        (new UpdateWarehouseProductAction($this->warehouse, $this->warehouseProduct, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }

    public function delete(): void
    {
        (new DeleteWarehouseProductAction($this->warehouse, $this->warehouseProduct))->handle();
    }

    public function changeStatus(ChangeStatusWarehouseProductData $data, bool $refresh = false): self
    {
        (new ChangeStatusWarehouseProductAction($this->warehouse, $this->warehouseProduct, $data))->handle();

        return $refresh ? $this->refresh() : $this;
    }
}
