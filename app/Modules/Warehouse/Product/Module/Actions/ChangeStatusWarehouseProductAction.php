<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Actions;

use Warehouse\Default\Module\Entities\Warehouse;
use Warehouse\Product\Module\Data\WarehouseProduct\ChangeStatusWarehouseProductData;
use Warehouse\Product\Module\Dictionaries\WarehouseProductDictionary;
use Warehouse\Product\Module\Entities\WarehouseProduct;
use Warehouse\Product\Module\Enums\WarehouseProductStatusEnum;
use Warehouse\Product\Module\Exceptions\Entity\WarehouseProduct\WarehouseProductNotChangeStatus;

final class ChangeStatusWarehouseProductAction extends AbstractWarehouseProductAction
{
    public function __construct(
        public Warehouse $warehouse,
        public WarehouseProduct $warehouseProduct,
        public ChangeStatusWarehouseProductData $data
    ) {
        parent::__construct($warehouse, $warehouseProduct);
    }

    public function handle(): void
    {
        if ($this->warehouseProduct->{WarehouseProductDictionary::FIELD_STATUS} === $this->data->status) {
            return;
        }

        $this->validate();

        match ($this->data->status) {
            WarehouseProductStatusEnum::NEW => throw new WarehouseProductNotChangeStatus('The warehouse product cannot change the status to NEW'),
            // TODO: добавить обработку статусов
            default => $this->repository->changeStatus($this->warehouse, $this->warehouseProduct, $this->data)
        };
    }

    public function validate(): void
    {
        parent::validate();

        match ($this->warehouseProduct->{WarehouseProductDictionary::FIELD_STATUS}) {
            // TODO: добавить обработку статусов
            default => null
        };
    }
}
