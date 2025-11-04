<?php

declare(strict_types=1);

namespace Project\Product\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use DB;
use Default\Seo\Module\Dictionaries\SeoDictionary;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Illuminate\Database\Eloquent\Collection;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Repositories\Contracts\Config\ProjectUrlRepositoryContract;
use Project\Product\Module\Data\ProjectProduct\AttachProjectProductData;
use Project\Product\Module\Data\ProjectProduct\ChangeStatusProjectProductData;
use Project\Product\Module\Data\ProjectProduct\CreateProjectProductData;
use Project\Product\Module\Data\ProjectProduct\Log\ChangeStatusProjectProductLogData;
use Project\Product\Module\Data\ProjectProduct\Log\UpdateProjectProductLogData;
use Project\Product\Module\Data\ProjectProduct\UpdateProjectProductData;
use Project\Product\Module\Dictionaries\ProjectProductDictionary;
use Project\Product\Module\Entities\ProjectProduct;
use Project\Product\Module\Enums\ProjectProductLogTypeEnum;
use Project\Product\Module\Enums\ProjectProductStatusEnum;
use Project\Product\Module\Exceptions\Entity\ProjectProduct\ProjectProductNotChangeStatus;
use Project\Product\Module\Exceptions\Entity\ProjectProduct\ProjectProductNotCreated;
use Project\Product\Module\Exceptions\Entity\ProjectProduct\ProjectProductNotDeleted;
use Project\Product\Module\Exceptions\Entity\ProjectProduct\ProjectProductNotFound;
use Project\Product\Module\Exceptions\Entity\ProjectProduct\ProjectProductNotUpdated;
use Project\Product\Module\Repositories\Contracts\ProjectProductRepositoryContract;
use Shop\Product\Module\Dictionaries\ProductDictionary;
use Shop\Product\Module\Entities\Product;
use Shop\Product\Module\Repositories\Contracts\ProductRepositoryContract;
use Throwable;

final readonly class ProjectProductRepository extends AbstractRepository implements ProjectProductRepositoryContract
{
    private array $defaultRelationships;

    public function __construct(
        public ProductRepositoryContract $realProduct,
        public ProjectUrlRepositoryContract $url
    ) {
        $this->defaultRelationships = [];
    }

    public function realProduct(): ProductRepositoryContract
    {
        return $this->realProduct;
    }

    public function url(): ProjectUrlRepositoryContract
    {
        return $this->url;
    }

    // ---

    public function existsById(Project $project, string $projectProductId): bool
    {
        return $project->productList()->whereKey($projectProductId)->exists();
    }

    public function existsBySlug(Project $project, string $slug): bool
    {
        return $project->productList()
            ->withWhereHas(
                UrlDictionary::RELATIONSHIP_URL,
                static fn ($query) => $query->where(UrlDictionary::FIELD_SLUG, $slug)
            )
            ->exists();
    }

    public function existsByPath(Project $project, string $path): bool
    {
        return $project->productList()
            ->withWhereHas(
                UrlDictionary::RELATIONSHIP_URL,
                static fn ($query) => $query->where(UrlDictionary::FIELD_PATH, $path)
            )
            ->exists();
    }

    public function findById(Project $project, string $projectProductId): ProjectProduct
    {
        return $project->productList()->whereKey($projectProductId)->first() ?? throw new ProjectProductNotFound();
    }

    public function findBySlug(Project $project, string $slug): ProjectProduct
    {
        return $project->productList()
            ->withWhereHas(
                UrlDictionary::RELATIONSHIP_URL,
                static fn ($query) => $query->where(UrlDictionary::FIELD_SLUG, $slug)
            )
            ->first() ?? throw new ProjectProductNotFound();
    }

    public function findByPath(Project $project, string $path): ProjectProduct
    {
        return $project->productList()
            ->withWhereHas(
                UrlDictionary::RELATIONSHIP_URL,
                static fn ($query) => $query->where(UrlDictionary::FIELD_PATH, $path)
            )
            ->first() ?? throw new ProjectProductNotFound();
    }

    public function getListById(Project $project, array $projectProductIdList): Collection
    {
        return $project->productList()->findMany($projectProductIdList);
    }

    public function load(
        Project $project,
        ProjectProduct $projectProduct,
        string|array $relationship = []
    ): ProjectProduct {
        if (is_string($relationship)) {
            $relationship = ! str_contains($relationship, ',') ? [$relationship] : explode(',', $relationship);
        }

        $relationship = array_map(static fn (string $element) => mb_trim($element), $relationship);

        $projectProduct->load(array_unique(array_merge($relationship, $this->defaultRelationships)));

        return $projectProduct;
    }

    public function fresh(Project $project, ProjectProduct $projectProduct): ProjectProduct
    {
        return $this->findById($project, $projectProduct->getKey());
    }

    public function create(Project $project, CreateProjectProductData $data): ProjectProduct
    {
        try {
            return DB::transaction(static function () use ($project, $data): ProjectProduct {
                /** @var ProjectProduct $projectProduct */
                $projectProduct = $project->productList()->create($data->toArray());

                $projectProduct->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ProjectProductLogTypeEnum::NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                return $projectProduct;
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProjectProductNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function attach(
        Project $project,
        Product $product,
        AttachProjectProductData $data
    ): ProjectProduct {
        try {
            return DB::transaction(static function () use ($project, $product, $data): ProjectProduct {
                $projectProduct = $project->productList()->create([
                    ProductDictionary::FIELD_RELATION_ID => $product->getKey(),
                    ...$data->except(SeoDictionary::RELATIONSHIP_SEO, UrlDictionary::RELATIONSHIP_URL)->toArray(),
                ]);

                $projectProduct->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ProjectProductLogTypeEnum::NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                return $projectProduct;
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProjectProductNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(
        Project $project,
        ProjectProduct $projectProduct,
        UpdateProjectProductData $data
    ): void {
        $projectProduct = $this->findById($project, $projectProduct->getKey());

        try {
            DB::transaction(static function () use ($projectProduct, $data): void {
                $projectProduct->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ProjectProductLogTypeEnum::UPDATE,
                    ModelDictionary::FIELD_DATA => UpdateProjectProductLogData::from(['new_data' => $data]),
                ]);

                $projectProduct->update($data->toArray());
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProjectProductNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function delete(
        Project $project,
        ProjectProduct $projectProduct
    ): void {
        $projectProduct = $this->findById($project, $projectProduct->getKey());

        try {
            DB::transaction(static function () use ($projectProduct): void {
                $projectProduct->logList()->create([ModelDictionary::FIELD_LOG_TYPE => ProjectProductLogTypeEnum::DELETE]);
                $projectProduct->delete();
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProjectProductNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function changeStatus(
        Project $project,
        ProjectProduct $projectProduct,
        ChangeStatusProjectProductData $data
    ): void {
        $projectProduct = $this->findById($project, $projectProduct->getKey());

        try {
            DB::transaction(static function () use ($projectProduct, $data): void {
                $projectProduct->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ProjectProductLogTypeEnum::CHANGE_STATUS,
                    ModelDictionary::FIELD_DATA => ChangeStatusProjectProductLogData::from([
                        'old_status' => $projectProduct->{ProjectProductDictionary::FIELD_STATUS} ?? ProjectProductStatusEnum::default(),
                        'new_status' => $data->status,
                        'data' => $data->data,
                    ]),
                ]);

                $projectProduct->statusList()->create([
                    ModelDictionary::FIELD_STATUS => $data->status,
                    ModelDictionary::FIELD_STATUS_NOTES => $data->notes,
                ]);

                $projectProduct->forceFill([ProjectProductDictionary::FIELD_STATUS => $data->status])->save();
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProjectProductNotChangeStatus($e->getMessage(), previous: $e);
        }
    }
}
