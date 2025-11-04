<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use App\Repositories\Traits\HasDefaultRelationships;
use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Discount\Module\Data\Discount\ChangeStatusDiscountData;
use Shop\Discount\Module\Data\Discount\CreateDiscountData;
use Shop\Discount\Module\Data\Discount\Log\ChangeStatusDiscountLogData;
use Shop\Discount\Module\Data\Discount\Log\UpdateDiscountLogData;
use Shop\Discount\Module\Data\Discount\UpdateDiscountData;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Enums\DiscountLogTypeEnum;
use Shop\Discount\Module\Enums\DiscountStatusEnum;
use Shop\Discount\Module\Exceptions\Entity\Discount\DiscountNotChangeStatus;
use Shop\Discount\Module\Exceptions\Entity\Discount\DiscountNotCreated;
use Shop\Discount\Module\Exceptions\Entity\Discount\DiscountNotDeleted;
use Shop\Discount\Module\Exceptions\Entity\Discount\DiscountNotFound;
use Shop\Discount\Module\Exceptions\Entity\Discount\DiscountNotUpdated;
use Shop\Discount\Module\Repositories\Contracts\DiscountRepositoryContract;
use Throwable;

final readonly class DiscountRepository extends AbstractRepository implements DiscountRepositoryContract
{
    use HasDefaultRelationships;

    public function __construct(private array $defaultRelationships = []) {}

    public function existsById(string $discountId): bool
    {
        return Discount::query()->whereKey($discountId)->exists();
    }

    public function findById(string $discountId, string|array $relationship = []): Discount
    {
        return Discount::query()
            ->whereKey($discountId)
            ->with($this->updateRelationships($relationship))
            ->first() ?? throw new DiscountNotFound();
    }

    /** @return Collection<Discount> */
    public function getList(string|array $relationship = []): Collection
    {
        return Discount::query()
            ->with($this->updateRelationships($relationship))
            ->get();
    }

    /** @return LengthAwarePaginator<Discount> */
    public function getListWithPagination(string|array $relationship = []): LengthAwarePaginator
    {
        return Discount::query()
            ->with($this->updateRelationships($relationship))
            ->paginate();
    }

    public function load(Discount $discount, string|array $relationship = []): Discount
    {
        return $discount->load($this->updateRelationships($relationship));
    }

    public function fresh(Discount $discount): Discount
    {
        return $discount->fresh();
    }

    public function create(CreateDiscountData $data): Discount
    {
        try {
            return DB::transaction(function () use ($data): Discount {
                /** @var Discount $discount */
                $discount = Discount::query()
                    ->with($this->updateRelationships())
                    ->create($data->toArray());

                $discount->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => DiscountLogTypeEnum::NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                return $discount;
            });
        } catch (Throwable $e) {
            report($e);
            throw new DiscountNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(Discount $discount, UpdateDiscountData $data): void
    {
        try {
            DB::transaction(static function () use ($discount, $data): void {
                $discount->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => DiscountLogTypeEnum::UPDATE,
                    ModelDictionary::FIELD_DATA => UpdateDiscountLogData::from(['new_data' => $data]),
                ]);

                $discount->update($data->toArray());
            });
        } catch (Throwable $e) {
            report($e);
            throw new DiscountNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function delete(Discount $discount): void
    {
        try {
            DB::transaction(static function () use ($discount): void {
                $discount->logList()->create([ModelDictionary::FIELD_LOG_TYPE => DiscountLogTypeEnum::DELETE]);
                $discount->delete();
            });
        } catch (Throwable $e) {
            report($e);
            throw new DiscountNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function changeStatus(Discount $discount, ChangeStatusDiscountData $data): void
    {
        try {
            DB::transaction(static function () use ($discount, $data): void {
                $discount->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => DiscountLogTypeEnum::CHANGE_STATUS,
                    ModelDictionary::FIELD_DATA => ChangeStatusDiscountLogData::from([
                        'old_status' => $discount->{DiscountDictionary::FIELD_STATUS} ?? DiscountStatusEnum::default(),
                        'new_status' => $data->status,
                        'data' => $data->data,
                    ]),
                ]);

                $discount->statusList()->create([
                    ModelDictionary::FIELD_STATUS => $data->status,
                    ModelDictionary::FIELD_STATUS_NOTES => $data->notes,
                ]);

                $discount->forceFill([DiscountDictionary::FIELD_STATUS => $data->status])->save();
            });
        } catch (Throwable $e) {
            report($e);
            throw new DiscountNotChangeStatus($e->getMessage(), previous: $e);
        }
    }
}
