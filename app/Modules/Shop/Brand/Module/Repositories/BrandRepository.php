<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use App\Repositories\Traits\HasDefaultRelationships;
use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Brand\Module\Data\Brand\ChangeStatusBrandData;
use Shop\Brand\Module\Data\Brand\CreateBrandData;
use Shop\Brand\Module\Data\Brand\Log\ChangeStatusBrandLogData;
use Shop\Brand\Module\Data\Brand\Log\UpdateBrandLogData;
use Shop\Brand\Module\Data\Brand\UpdateBrandData;
use Shop\Brand\Module\Dictionaries\BrandDictionary;
use Shop\Brand\Module\Entities\Brand;
use Shop\Brand\Module\Enums\BrandLogTypeEnum;
use Shop\Brand\Module\Enums\BrandStatusEnum;
use Shop\Brand\Module\Exceptions\Entity\Brand\BrandNotChangeStatus;
use Shop\Brand\Module\Exceptions\Entity\Brand\BrandNotCreated;
use Shop\Brand\Module\Exceptions\Entity\Brand\BrandNotDeleted;
use Shop\Brand\Module\Exceptions\Entity\Brand\BrandNotFound;
use Shop\Brand\Module\Exceptions\Entity\Brand\BrandNotUpdated;
use Shop\Brand\Module\Repositories\Contracts\BrandRepositoryContract;
use Throwable;

final readonly class BrandRepository extends AbstractRepository implements BrandRepositoryContract
{
    use HasDefaultRelationships;

    public function __construct(private array $defaultRelationships = []) {}

    public function existsById(string $brandId): bool
    {
        return Brand::query()->whereKey($brandId)->exists();
    }

    public function findById(string $brandId, string|array $relationship = []): Brand
    {
        return Brand::query()
            ->whereKey($brandId)
            ->with($this->updateRelationships($relationship))
            ->first() ?? throw new BrandNotFound();
    }

    /** @return Collection<Brand> */
    public function getList(string|array $relationship = []): Collection
    {
        return Brand::query()
            ->with($this->updateRelationships($relationship))
            ->get();
    }

    /** @return LengthAwarePaginator<Brand> */
    public function getListWithPagination(string|array $relationship = []): LengthAwarePaginator
    {
        return Brand::query()
            ->with($this->updateRelationships($relationship))
            ->paginate();
    }

    public function load(Brand $brand, string|array $relationship = []): Brand
    {
        return $brand->load($this->updateRelationships($relationship));
    }

    public function fresh(Brand $brand): Brand
    {
        return $brand->fresh();
    }

    public function create(CreateBrandData $data): Brand
    {
        try {
            return DB::transaction(function () use ($data): Brand {
                /** @var Brand $brand */
                $brand = Brand::query()
                    ->with($this->updateRelationships())
                    ->create($data->toArray());

                $brand->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => BrandLogTypeEnum::NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                return $brand;
            });
        } catch (Throwable $e) {
            report($e);
            throw new BrandNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(Brand $brand, UpdateBrandData $data): void
    {
        try {
            DB::transaction(static function () use ($brand, $data): void {
                $brand->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => BrandLogTypeEnum::UPDATE,
                    ModelDictionary::FIELD_DATA => UpdateBrandLogData::from(['new_data' => $data]),
                ]);

                $brand->update($data->toArray());
            });
        } catch (Throwable $e) {
            report($e);
            throw new BrandNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function delete(Brand $brand): void
    {
        try {
            DB::transaction(static function () use ($brand): void {
                $brand->logList()->create([ModelDictionary::FIELD_LOG_TYPE => BrandLogTypeEnum::DELETE]);
                $brand->delete();
            });
        } catch (Throwable $e) {
            report($e);
            throw new BrandNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function changeStatus(Brand $brand, ChangeStatusBrandData $data): void
    {
        try {
            DB::transaction(static function () use ($brand, $data): void {
                $brand->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => BrandLogTypeEnum::CHANGE_STATUS,
                    ModelDictionary::FIELD_DATA => ChangeStatusBrandLogData::from([
                        'old_status' => $brand->{BrandDictionary::FIELD_STATUS} ?? BrandStatusEnum::default(),
                        'new_status' => $data->status,
                        'data' => $data->data,
                    ]),
                ]);

                $brand->statusList()->create([
                    ModelDictionary::FIELD_STATUS => $data->status,
                    ModelDictionary::FIELD_STATUS_NOTES => $data->notes,
                ]);

                $brand->forceFill([BrandDictionary::FIELD_STATUS => $data->status])->save();
            });
        } catch (Throwable $e) {
            report($e);
            throw new BrandNotChangeStatus($e->getMessage(), previous: $e);
        }
    }
}
