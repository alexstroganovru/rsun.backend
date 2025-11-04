<?php

declare(strict_types=1);

namespace Http\Admin\Module\Repositories\Shop;

use App\Repositories\Traits\HasDefaultRelationships;
use Http\Admin\Module\Repositories\AbstractRepository;
use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopDiscountHttpRepositoryContract;
use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Discount\Module\Entities\Discount;
use Shop\Discount\Module\Repositories\Contracts\DiscountRepositoryContract;
use Shop\Discount\Module\Services\DiscountManager;

final readonly class AdminShopDiscountHttpRepository extends AbstractRepository implements AdminShopDiscountHttpRepositoryContract
{
    use HasDefaultRelationships;

    private DiscountRepositoryContract $baseRepository;

    public function __construct(private array $defaultRelationships = [])
    {
        $this->baseRepository = DiscountManager::repository();
    }

    public function getListWithPagination(string|array $relationship = []): LengthAwarePaginator
    {
        return $this->baseRepository->getListWithPagination($this->updateRelationships($relationship));
    }

    public function findById(string $discountId, string|array $relationship = []): Discount
    {
        return $this->baseRepository->findById($discountId, $this->updateRelationships($relationship));
    }
}
