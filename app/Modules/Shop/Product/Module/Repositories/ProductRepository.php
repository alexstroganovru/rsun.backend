<?php

declare(strict_types=1);

namespace Shop\Product\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use App\Repositories\Traits\HasDefaultRelationships;
use DB;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Product\Module\Data\Product\ChangeStatusProductData;
use Shop\Product\Module\Data\Product\CreateProductData;
use Shop\Product\Module\Data\Product\Log\ChangeStatusProductLogData;
use Shop\Product\Module\Data\Product\Log\UpdateProductLogData;
use Shop\Product\Module\Data\Product\UpdateProductData;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Enums\ProductLogTypeEnum;
use Shop\Product\Module\Enums\ProductStatusEnum;
use Shop\Product\Module\Exceptions\Entity\Product\ProductNotChangeStatus;
use Shop\Product\Module\Exceptions\Entity\Product\ProductNotCreated;
use Shop\Product\Module\Exceptions\Entity\Product\ProductNotDeleted;
use Shop\Product\Module\Exceptions\Entity\Product\ProductNotFound;
use Shop\Product\Module\Exceptions\Entity\Product\ProductNotUpdated;
use Shop\Product\Module\Exceptions\Entity\Product\ProductParentNotFound;
use Shop\Product\Module\Repositories\Contracts\ProductRepositoryContract;
use Throwable;

final readonly class ProductRepository extends AbstractRepository implements ProductRepositoryContract
{
    use HasDefaultRelationships;

    public function __construct(private array $defaultRelationships = []) {}

    public function existsById(string $productId): bool
    {
        return Product::query()->whereKey($productId)->exists();
    }

    public function findById(string $productId, string|array $relationship = []): Product
    {
        return Product::query()
            ->whereKey($productId)
            ->with($this->updateRelationships($relationship))
            ->first() ?? throw new ProductNotFound();
    }

    /** @return Collection<Product> */
    public function getList(string|array $relationship = []): Collection
    {
        return Product::query()->with($this->updateRelationships($relationship))->get();
    }

    /** @return LengthAwarePaginator<Product> */
    public function getListWithPagination(string|array $relationship = []): LengthAwarePaginator
    {
        return Product::query()->with($this->updateRelationships($relationship))->paginate();
    }

    public function getRootListWithPagination(string|array $relationship = []): LengthAwarePaginator
    {
        return Product::query()
            ->whereIsRoot()
            ->with($this->updateRelationships($relationship))
            ->paginate();
    }

    public function load(Product $product, string|array $relationship = []): Product
    {
        return $product->load($this->updateRelationships($relationship));
    }

    public function fresh(Product $product): Product
    {
        return $product->fresh();
    }

    public function create(CreateProductData $data): Product
    {
        ($data->parent_id !== null && ! $this->existsById($data->parent_id)) && throw new ProductParentNotFound();

        try {
            return DB::transaction(function () use ($data): Product {
                /** @var Product $product */
                $product = Product::query()
                    ->with($this->updateRelationships())
                    ->create($data->toArray());

                $product->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ProductLogTypeEnum::NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                return $product;
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProductNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(Product $product, UpdateProductData $data): void
    {
        try {
            DB::transaction(static function () use ($product, $data): void {
                $product->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ProductLogTypeEnum::UPDATE,
                    ModelDictionary::FIELD_DATA => UpdateProductLogData::from(['new_data' => $data]),
                ]);

                $product->update($data->toArray());
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProductNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function delete(Product $product): void
    {
        try {
            DB::transaction(static function () use ($product): void {
                $product->logList()->create([ModelDictionary::FIELD_LOG_TYPE => ProductLogTypeEnum::DELETE]);
                $product->delete();
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProductNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function changeStatus(Product $product, ChangeStatusProductData $data): void
    {
        try {
            DB::transaction(static function () use ($product, $data): void {
                $product->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ProductLogTypeEnum::CHANGE_STATUS,
                    ModelDictionary::FIELD_DATA => ChangeStatusProductLogData::from([
                        'old_status' => $product->{ProductDictionary::FIELD_STATUS} ?? ProductStatusEnum::default(),
                        'new_status' => $data->status,
                        'data' => $data->data,
                    ]),
                ]);

                $product->statusList()->create([
                    ModelDictionary::FIELD_STATUS => $data->status,
                    ModelDictionary::FIELD_STATUS_NOTES => $data->notes,
                ]);

                $product->forceFill([ProductDictionary::FIELD_STATUS => $data->status])->save();
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProductNotChangeStatus($e->getMessage(), previous: $e);
        }
    }
}
