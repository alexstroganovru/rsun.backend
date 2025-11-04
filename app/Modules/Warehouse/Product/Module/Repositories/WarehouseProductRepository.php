<?php

declare(strict_types=1);

namespace Warehouse\Product\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use DB;
use Shop\Product\Module\Repositories\Contracts\ProductRepositoryContract;
use Throwable;
use Warehouse\Default\Module\Entities\Warehouse;
use Warehouse\Product\Module\Data\WarehouseProduct\ChangeStatusWarehouseProductData;
use Warehouse\Product\Module\Data\WarehouseProduct\CreateWarehouseProductData;
use Warehouse\Product\Module\Data\WarehouseProduct\Log\ChangeStatusWarehouseProductLogData;
use Warehouse\Product\Module\Data\WarehouseProduct\Log\UpdateWarehouseProductLogData;
use Warehouse\Product\Module\Data\WarehouseProduct\UpdateWarehouseProductData;
use Warehouse\Product\Module\Dictionaries\WarehouseProductDictionary;
use Warehouse\Product\Module\Entities\WarehouseProduct;
use Warehouse\Product\Module\Enums\WarehouseProductLogTypeEnum;
use Warehouse\Product\Module\Enums\WarehouseProductStatusEnum;
use Warehouse\Product\Module\Exceptions\Entity\WarehouseProduct\WarehouseProductNotChangeStatus;
use Warehouse\Product\Module\Exceptions\Entity\WarehouseProduct\WarehouseProductNotCreated;
use Warehouse\Product\Module\Exceptions\Entity\WarehouseProduct\WarehouseProductNotDeleted;
use Warehouse\Product\Module\Exceptions\Entity\WarehouseProduct\WarehouseProductNotFound;
use Warehouse\Product\Module\Exceptions\Entity\WarehouseProduct\WarehouseProductNotUpdated;
use Warehouse\Product\Module\Repositories\Contracts\WarehouseProductRepositoryContract;

final readonly class WarehouseProductRepository extends AbstractRepository implements WarehouseProductRepositoryContract
{
    private array $defaultRelationships;

    public function __construct(
        public ProductRepositoryContract $realProduct,
    ) {
        $this->defaultRelationships = [];
    }

    public function realProduct(): ProductRepositoryContract
    {
        return $this->realProduct;
    }

    // ---

    public function existsById(Warehouse $warehouse, string $warehouseProductId): bool
    {
        return $warehouse->productList()->whereKey($warehouseProductId)->exists();
    }

    public function findById(Warehouse $warehouse, string $warehouseProductId): WarehouseProduct
    {
        return $warehouse->productList()->whereKey($warehouseProductId)->first() ?? throw new WarehouseProductNotFound();
    }

    public function load(
        Warehouse $warehouse,
        WarehouseProduct $warehouseProduct,
        string|array $relationship = []
    ): WarehouseProduct {
        if (is_string($relationship)) {
            $relationship = ! str_contains($relationship, ',') ? [$relationship] : explode(',', $relationship);
        }

        $relationship = array_map(static fn (string $element) => mb_trim($element), $relationship);

        $warehouseProduct->load(array_unique(array_merge($relationship, $this->defaultRelationships)));

        return $warehouseProduct;
    }

    public function fresh(Warehouse $warehouse, WarehouseProduct $warehouseProduct): WarehouseProduct
    {
        return $this->findById($warehouse, $warehouseProduct->getKey());
    }

    public function create(Warehouse $warehouse, CreateWarehouseProductData $data): WarehouseProduct
    {
        try {
            return DB::transaction(static function () use ($warehouse, $data): WarehouseProduct {
                /** @var WarehouseProduct $warehouseProduct */
                $warehouseProduct = $warehouse->productList()->create($data->toArray());

                $warehouseProduct->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => WarehouseProductLogTypeEnum::NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                return $warehouseProduct;
            });
        } catch (Throwable $e) {
            report($e);
            throw new WarehouseProductNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(
        Warehouse $warehouse,
        WarehouseProduct $warehouseProduct,
        UpdateWarehouseProductData $data
    ): void {
        $warehouseProduct = $this->findById($warehouse, $warehouseProduct->getKey());

        try {
            DB::transaction(static function () use ($warehouseProduct, $data): void {
                $warehouseProduct->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => WarehouseProductLogTypeEnum::UPDATE,
                    ModelDictionary::FIELD_DATA => UpdateWarehouseProductLogData::from(['new_data' => $data]),
                ]);

                $warehouseProduct->update($data->toArray());
            });
        } catch (Throwable $e) {
            report($e);
            throw new WarehouseProductNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function delete(
        Warehouse $warehouse,
        WarehouseProduct $warehouseProduct
    ): void {
        $warehouseProduct = $this->findById($warehouse, $warehouseProduct->getKey());

        try {
            DB::transaction(static function () use ($warehouseProduct): void {
                $warehouseProduct->logList()->create([ModelDictionary::FIELD_LOG_TYPE => WarehouseProductLogTypeEnum::DELETE]);
                $warehouseProduct->delete();
            });
        } catch (Throwable $e) {
            report($e);
            throw new WarehouseProductNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function changeStatus(
        Warehouse $warehouse,
        WarehouseProduct $warehouseProduct,
        ChangeStatusWarehouseProductData $data
    ): void {
        $warehouseProduct = $this->findById($warehouse, $warehouseProduct->getKey());

        try {
            DB::transaction(static function () use ($warehouseProduct, $data): void {
                $warehouseProduct->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => WarehouseProductLogTypeEnum::CHANGE_STATUS,
                    ModelDictionary::FIELD_DATA => ChangeStatusWarehouseProductLogData::from([
                        'old_status' => $warehouseProduct->{WarehouseProductDictionary::FIELD_STATUS} ?? WarehouseProductStatusEnum::default(),
                        'new_status' => $data->status,
                        'data' => $data->data,
                    ]),
                ]);

                $warehouseProduct->statusList()->create([
                    ModelDictionary::FIELD_STATUS => $data->status,
                    ModelDictionary::FIELD_STATUS_NOTES => $data->notes,
                ]);

                $warehouseProduct->forceFill([WarehouseProductDictionary::FIELD_STATUS => $data->status])->save();
            });
        } catch (Throwable $e) {
            report($e);
            throw new WarehouseProductNotChangeStatus($e->getMessage(), previous: $e);
        }
    }
}
