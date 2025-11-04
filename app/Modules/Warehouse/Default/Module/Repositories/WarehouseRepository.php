<?php

declare(strict_types=1);

namespace Warehouse\Default\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use DB;
use Throwable;
use Warehouse\Default\Module\Data\Warehouse\ChangeStatusWarehouseData;
use Warehouse\Default\Module\Data\Warehouse\CreateWarehouseData;
use Warehouse\Default\Module\Data\Warehouse\Log\ChangeStatusWarehouseLogData;
use Warehouse\Default\Module\Data\Warehouse\Log\UpdateWarehouseLogData;
use Warehouse\Default\Module\Data\Warehouse\UpdateWarehouseData;
use Warehouse\Default\Module\Dictionaries\WarehouseDictionary;
use Warehouse\Default\Module\Entities\Warehouse;
use Warehouse\Default\Module\Enums\WarehouseLogTypeEnum;
use Warehouse\Default\Module\Enums\WarehouseStatusEnum;
use Warehouse\Default\Module\Exceptions\Entity\Warehouse\WarehouseNotChangeStatus;
use Warehouse\Default\Module\Exceptions\Entity\Warehouse\WarehouseNotCreated;
use Warehouse\Default\Module\Exceptions\Entity\Warehouse\WarehouseNotDeleted;
use Warehouse\Default\Module\Exceptions\Entity\Warehouse\WarehouseNotFound;
use Warehouse\Default\Module\Exceptions\Entity\Warehouse\WarehouseNotUpdated;
use Warehouse\Default\Module\Repositories\Contracts\WarehouseRepositoryContract;

final readonly class WarehouseRepository extends AbstractRepository implements WarehouseRepositoryContract
{
    private array $defaultRelationships;

    public function __construct()
    {
        $this->defaultRelationships = [];
    }

    public function existsById(string $warehouseId): bool
    {
        return Warehouse::query()->whereKey($warehouseId)->exists();
    }

    public function findById(string $warehouseId): Warehouse
    {
        return Warehouse::query()->whereKey($warehouseId)->first() ?? throw new WarehouseNotFound();
    }

    public function load(Warehouse $warehouse, string|array $relationship = []): Warehouse
    {
        if (is_string($relationship)) {
            $relationship = ! str_contains($relationship, ',') ? [$relationship] : explode(',', $relationship);
        }

        $relationship = array_map(static fn (string $element) => mb_trim($element), $relationship);

        $warehouse->load(array_unique(array_merge($relationship, $this->defaultRelationships)));

        return $warehouse;
    }

    public function fresh(Warehouse $warehouse): Warehouse
    {
        $load = [];

        foreach ($this->defaultRelationships as $relationship) {
            $warehouse->relationLoaded($relationship) && $load[] = $relationship;
        }

        ! blank($load) && $warehouse->load($load);

        return $warehouse;
    }

    public function create(CreateWarehouseData $data): Warehouse
    {
        try {
            return DB::transaction(static function () use ($data): Warehouse {
                /** @var Warehouse $warehouse */
                $warehouse = Warehouse::query()->create($data->toArray());

                $warehouse->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => WarehouseLogTypeEnum::NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                return $warehouse;
            });
        } catch (Throwable $e) {
            report($e);
            throw new WarehouseNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(Warehouse $warehouse, UpdateWarehouseData $data): void
    {
        try {
            DB::transaction(static function () use ($warehouse, $data): void {
                $warehouse->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => WarehouseLogTypeEnum::UPDATE,
                    ModelDictionary::FIELD_DATA => UpdateWarehouseLogData::from(['new_data' => $data]),
                ]);

                $warehouse->update($data->toArray());
            });
        } catch (Throwable $e) {
            report($e);
            throw new WarehouseNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function delete(Warehouse $warehouse): void
    {
        try {
            DB::transaction(static function () use ($warehouse): void {
                $warehouse->logList()->create([ModelDictionary::FIELD_LOG_TYPE => WarehouseLogTypeEnum::DELETE]);
                $warehouse->delete();
            });
        } catch (Throwable $e) {
            report($e);
            throw new WarehouseNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function changeStatus(Warehouse $warehouse, ChangeStatusWarehouseData $data): void
    {
        try {
            DB::transaction(static function () use ($warehouse, $data): void {
                $warehouse->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => WarehouseLogTypeEnum::CHANGE_STATUS,
                    ModelDictionary::FIELD_DATA => ChangeStatusWarehouseLogData::from([
                        'old_status' => $warehouse->{WarehouseDictionary::FIELD_STATUS} ?? WarehouseStatusEnum::default(),
                        'new_status' => $data->status,
                        'data' => $data->data,
                    ]),
                ]);

                $warehouse->statusList()->create([
                    ModelDictionary::FIELD_STATUS => $data->status,
                    ModelDictionary::FIELD_STATUS_NOTES => $data->notes,
                ]);

                $warehouse->forceFill([WarehouseDictionary::FIELD_STATUS => $data->status])->save();
            });
        } catch (Throwable $e) {
            report($e);
            throw new WarehouseNotChangeStatus($e->getMessage(), previous: $e);
        }
    }
}
