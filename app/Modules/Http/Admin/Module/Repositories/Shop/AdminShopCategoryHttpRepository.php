<?php

declare(strict_types=1);

namespace Http\Admin\Module\Repositories\Shop;

use App\Repositories\Traits\HasDefaultRelationships;
use Http\Admin\Module\Repositories\AbstractRepository;
use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopCategoryHttpRepositoryContract;
use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Category\Module\Entities\Category;
use Shop\Category\Module\Repositories\Contracts\CategoryRepositoryContract;
use Shop\Category\Module\Services\CategoryManager;

final readonly class AdminShopCategoryHttpRepository extends AbstractRepository implements AdminShopCategoryHttpRepositoryContract
{
    use HasDefaultRelationships;

    private CategoryRepositoryContract $baseRepository;

    public function __construct(private array $defaultRelationships = [])
    {
        $this->baseRepository = CategoryManager::repository();
    }

    public function getListWithPagination(string|array $relationship = []): LengthAwarePaginator
    {
        return $this->baseRepository->getListWithPagination($this->updateRelationships($relationship));
    }

    public function findById(string $categoryId, string|array $relationship = []): Category
    {
        return $this->baseRepository->findById($categoryId, $this->updateRelationships($relationship));
    }
}
