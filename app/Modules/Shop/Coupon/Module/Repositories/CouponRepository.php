<?php

declare(strict_types=1);

namespace Shop\Coupon\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use App\Repositories\Traits\HasDefaultRelationships;
use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Coupon\Module\Data\Coupon\ChangeStatusCouponData;
use Shop\Coupon\Module\Data\Coupon\CreateCouponData;
use Shop\Coupon\Module\Data\Coupon\Log\ChangeStatusCouponLogData;
use Shop\Coupon\Module\Data\Coupon\Log\UpdateCouponLogData;
use Shop\Coupon\Module\Data\Coupon\UpdateCouponData;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Coupon\Module\Enums\CouponLogTypeEnum;
use Shop\Coupon\Module\Enums\CouponStatusEnum;
use Shop\Coupon\Module\Exceptions\Entity\Coupon\CouponNotChangeStatus;
use Shop\Coupon\Module\Exceptions\Entity\Coupon\CouponNotCreated;
use Shop\Coupon\Module\Exceptions\Entity\Coupon\CouponNotDeleted;
use Shop\Coupon\Module\Exceptions\Entity\Coupon\CouponNotFound;
use Shop\Coupon\Module\Exceptions\Entity\Coupon\CouponNotUpdated;
use Shop\Coupon\Module\Repositories\Contracts\CouponRepositoryContract;
use Throwable;

final readonly class CouponRepository extends AbstractRepository implements CouponRepositoryContract
{
    use HasDefaultRelationships;

    public function __construct(private array $defaultRelationships = []) {}

    public function existsById(string $couponId): bool
    {
        return Coupon::query()->whereKey($couponId)->exists();
    }

    public function findById(string $couponId, string|array $relationship = []): Coupon
    {
        return Coupon::query()
            ->whereKey($couponId)
            ->with($this->updateRelationships($relationship))
            ->first() ?? throw new CouponNotFound();
    }

    /** @return Collection<Coupon> */
    public function getList(string|array $relationship = []): Collection
    {
        return Coupon::query()
            ->with($this->updateRelationships($relationship))
            ->get();
    }

    /** @return LengthAwarePaginator<Coupon> */
    public function getListWithPagination(string|array $relationship = []): LengthAwarePaginator
    {
        return Coupon::query()
            ->with($this->updateRelationships($relationship))
            ->paginate();
    }

    public function load(Coupon $coupon, string|array $relationship = []): Coupon
    {
        return $coupon->load($this->updateRelationships($relationship));
    }

    public function fresh(Coupon $coupon): Coupon
    {
        return $coupon->fresh();
    }

    public function create(CreateCouponData $data): Coupon
    {
        try {
            return DB::transaction(function () use ($data): Coupon {
                /** @var Coupon $coupon */
                $coupon = Coupon::query()
                    ->with($this->updateRelationships())
                    ->create($data->toArray());

                $coupon->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => CouponLogTypeEnum::NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                return $coupon;
            });
        } catch (Throwable $e) {
            report($e);
            throw new CouponNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(Coupon $coupon, UpdateCouponData $data): void
    {
        try {
            DB::transaction(static function () use ($coupon, $data): void {
                $coupon->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => CouponLogTypeEnum::UPDATE,
                    ModelDictionary::FIELD_DATA => UpdateCouponLogData::from(['new_data' => $data]),
                ]);

                $coupon->update($data->toArray());
            });
        } catch (Throwable $e) {
            report($e);
            throw new CouponNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function delete(Coupon $coupon): void
    {
        try {
            DB::transaction(static function () use ($coupon): void {
                $coupon->logList()->create([ModelDictionary::FIELD_LOG_TYPE => CouponLogTypeEnum::DELETE]);
                $coupon->delete();
            });
        } catch (Throwable $e) {
            report($e);
            throw new CouponNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function changeStatus(Coupon $coupon, ChangeStatusCouponData $data): void
    {
        try {
            DB::transaction(static function () use ($coupon, $data): void {
                $coupon->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => CouponLogTypeEnum::CHANGE_STATUS,
                    ModelDictionary::FIELD_DATA => ChangeStatusCouponLogData::from([
                        'old_status' => $coupon->{CouponDictionary::FIELD_STATUS} ?? CouponStatusEnum::default(),
                        'new_status' => $data->status,
                        'data' => $data->data,
                    ]),
                ]);

                $coupon->statusList()->create([
                    ModelDictionary::FIELD_STATUS => $data->status,
                    ModelDictionary::FIELD_STATUS_NOTES => $data->notes,
                ]);

                $coupon->forceFill([CouponDictionary::FIELD_STATUS => $data->status])->save();
            });
        } catch (Throwable $e) {
            report($e);
            throw new CouponNotChangeStatus($e->getMessage(), previous: $e);
        }
    }
}
