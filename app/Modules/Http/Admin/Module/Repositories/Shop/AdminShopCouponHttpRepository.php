<?php

declare(strict_types=1);

namespace Http\Admin\Module\Repositories\Shop;

use App\Repositories\Traits\HasDefaultRelationships;
use Http\Admin\Module\Repositories\AbstractRepository;
use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopCouponHttpRepositoryContract;
use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Coupon\Module\Repositories\Contracts\CouponRepositoryContract;
use Shop\Coupon\Module\Services\CouponManager;

final readonly class AdminShopCouponHttpRepository extends AbstractRepository implements AdminShopCouponHttpRepositoryContract
{
    use HasDefaultRelationships;

    private CouponRepositoryContract $baseRepository;

    public function __construct(private array $defaultRelationships = [])
    {
        $this->baseRepository = CouponManager::repository();
    }

    public function getListWithPagination(string|array $relationship = []): LengthAwarePaginator
    {
        return $this->baseRepository->getListWithPagination($this->updateRelationships($relationship));
    }

    public function findById(string $couponId, string|array $relationship = []): Coupon
    {
        return $this->baseRepository->findById($couponId, $this->updateRelationships($relationship));
    }
}
