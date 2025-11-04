<?php

declare(strict_types=1);

namespace Http\Admin\Module\Repositories\Shop;

use App\Repositories\Traits\HasDefaultRelationships;
use Http\Admin\Module\Repositories\AbstractRepository;
use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopBrandHttpRepositoryContract;
use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Brand\Module\Entities\Brand;
use Shop\Brand\Module\Repositories\Contracts\BrandRepositoryContract;
use Shop\Brand\Module\Services\BrandManager;

final readonly class AdminShopBrandHttpRepository extends AbstractRepository implements AdminShopBrandHttpRepositoryContract
{
    use HasDefaultRelationships;

    private BrandRepositoryContract $baseRepository;

    public function __construct(private array $defaultRelationships = [])
    {
        $this->baseRepository = BrandManager::repository();
    }

    public function getListWithPagination(string|array $relationship = []): LengthAwarePaginator
    {
        return $this->baseRepository->getListWithPagination($this->updateRelationships($relationship));
    }

    public function findById(string $brandId, string|array $relationship = []): ?Brand
    {
        return $this->baseRepository->findById($brandId, $this->updateRelationships($relationship));
    }
}
