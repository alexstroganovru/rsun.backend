<?php

declare(strict_types=1);

namespace Http\Admin\Module\Repositories\Shop;

use App\Dictionaries\ModelDictionary;
use App\Repositories\Traits\HasDefaultRelationships;
use Http\Admin\Module\Repositories\AbstractRepository;
use Http\Admin\Module\Repositories\Contracts\Shop\AdminShopProductHttpRepositoryContract;
use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Repositories\ProductRepository;
use Shop\Product\Module\Services\ProductManager;

final readonly class AdminShopProductHttpRepository extends AbstractRepository implements AdminShopProductHttpRepositoryContract
{
    use HasDefaultRelationships;

    private ProductRepository $baseRepository;

    public function __construct(
        private array $defaultRelationships = [
            ModelDictionary::FIELD_CHILDREN,
            ProductDictionary::RELATIONSHIP_CATEGORY,
        ]
    ) {
        $this->baseRepository = ProductManager::repository();
    }

    public function getListWithPagination(string|array $relationship = []): LengthAwarePaginator
    {
        return $this->baseRepository->getRootListWithPagination($this->updateRelationships($relationship));
    }

    public function findById(string $productId, string|array $relationship = []): Product
    {
        return $this->baseRepository->findById($productId, $this->updateRelationships($relationship));
    }
}
