<?php

declare(strict_types=1);

namespace Shop\Category\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use App\Repositories\Traits\HasDefaultRelationships;
use DB;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;
use Shop\Category\Module\Data\Category\ChangeStatusCategoryData;
use Shop\Category\Module\Data\Category\CreateCategoryData;
use Shop\Category\Module\Data\Category\Log\ChangeStatusCategoryLogData;
use Shop\Category\Module\Data\Category\Log\UpdateCategoryLogData;
use Shop\Category\Module\Data\Category\UpdateCategoryData;
use Shop\Category\Module\Dictionaries\CategoryDictionary;
use Shop\Category\Module\Entities\Category;
use Shop\Category\Module\Enums\CategoryLogTypeEnum;
use Shop\Category\Module\Enums\CategoryStatusEnum;
use Shop\Category\Module\Exceptions\Entity\Category\CategoryNotChangeStatus;
use Shop\Category\Module\Exceptions\Entity\Category\CategoryNotCreated;
use Shop\Category\Module\Exceptions\Entity\Category\CategoryNotDeleted;
use Shop\Category\Module\Exceptions\Entity\Category\CategoryNotFound;
use Shop\Category\Module\Exceptions\Entity\Category\CategoryNotUpdated;
use Shop\Category\Module\Exceptions\Entity\CategoryParentNotFound;
use Shop\Category\Module\Repositories\Contracts\CategoryRepositoryContract;
use Throwable;

final readonly class CategoryRepository extends AbstractRepository implements CategoryRepositoryContract
{
    use HasDefaultRelationships;

    public function __construct(private array $defaultRelationships = []) {}

    public function existsById(string $categoryId): bool
    {
        return Category::query()->whereKey($categoryId)->exists();
    }

    public function findById(string $categoryId, string|array $relationship = []): Category
    {
        return Category::query()
            ->whereKey($categoryId)
            ->with($this->updateRelationships($relationship))
            ->first() ?? throw new CategoryNotFound();
    }

    /** @return Collection<Category> */
    public function getList(string|array $relationship = []): Collection
    {
        return Category::query()
            ->with($this->updateRelationships($relationship))
            ->get();
    }

    /** @return LengthAwarePaginator<Category> */
    public function getListWithPagination(string|array $relationship = []): LengthAwarePaginator
    {
        return Category::query()
            ->with($this->updateRelationships($relationship))
            ->paginate();
    }

    public function load(Category $category, string|array $relationship = []): Category
    {
        return $category->load($this->updateRelationships($relationship));
    }

    public function fresh(Category $category): Category
    {
        return $category->fresh();
    }

    public function create(CreateCategoryData $data): Category
    {
        ($data->parent_id !== null && ! $this->existsById($data->parent_id)) && throw new CategoryParentNotFound();

        try {
            return DB::transaction(function () use ($data): Category {
                /** @var Category $category */
                $category = Category::query()
                    ->with($this->updateRelationships())
                    ->create($data->toArray());

                $category->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => CategoryLogTypeEnum::NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                return $category;
            });
        } catch (Throwable $e) {
            report($e);
            throw new CategoryNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(Category $category, UpdateCategoryData $data): void
    {
        try {
            DB::transaction(static function () use ($category, $data): void {
                $category->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => CategoryLogTypeEnum::UPDATE,
                    ModelDictionary::FIELD_DATA => UpdateCategoryLogData::from(['new_data' => $data]),
                ]);

                $dataArray = $data->toArray();
                if ($data->slug === null) {
                    unset($dataArray[UrlDictionary::FIELD_SLUG]);
                }

                $category->update($dataArray);
            });
        } catch (Throwable $e) {
            report($e);
            throw new CategoryNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function delete(Category $category): void
    {
        try {
            DB::transaction(static function () use ($category): void {
                $category->logList()->create([ModelDictionary::FIELD_LOG_TYPE => CategoryLogTypeEnum::DELETE]);
                $category->delete();
            });
        } catch (Throwable $e) {
            report($e);
            throw new CategoryNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function changeStatus(Category $category, ChangeStatusCategoryData $data): void
    {
        try {
            DB::transaction(static function () use ($category, $data): void {
                $category->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => CategoryLogTypeEnum::CHANGE_STATUS,
                    ModelDictionary::FIELD_DATA => ChangeStatusCategoryLogData::from([
                        'old_status' => $category->{CategoryDictionary::FIELD_STATUS} ?? CategoryStatusEnum::default(),
                        'new_status' => $data->status,
                        'data' => $data->data,
                    ]),
                ]);

                $category->statusList()->create([
                    ModelDictionary::FIELD_STATUS => $data->status,
                    ModelDictionary::FIELD_STATUS_NOTES => $data->notes,
                ]);

                $category->forceFill([CategoryDictionary::FIELD_STATUS => $data->status])->save();
            });
        } catch (Throwable $e) {
            report($e);
            throw new CategoryNotChangeStatus($e->getMessage(), previous: $e);
        }
    }
}
