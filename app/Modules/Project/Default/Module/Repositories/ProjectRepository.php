<?php

declare(strict_types=1);

namespace Project\Default\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use DB;
use Project\Default\Module\Data\Project\ChangeStatusProjectData;
use Project\Default\Module\Data\Project\CreateProjectData;
use Project\Default\Module\Data\Project\Log\ChangeStatusProjectLogData;
use Project\Default\Module\Data\Project\Log\UpdateProjectLogData;
use Project\Default\Module\Data\Project\UpdateProjectData;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Enums\ProjectLogTypeEnum;
use Project\Default\Module\Enums\ProjectStatusEnum;
use Project\Default\Module\Exceptions\Entity\Project\ProjectNotChangeStatus;
use Project\Default\Module\Exceptions\Entity\Project\ProjectNotCreated;
use Project\Default\Module\Exceptions\Entity\Project\ProjectNotDeleted;
use Project\Default\Module\Exceptions\Entity\Project\ProjectNotFound;
use Project\Default\Module\Exceptions\Entity\Project\ProjectNotUpdated;
use Project\Default\Module\Repositories\Contracts\ProjectBasketRepositoryContract;
use Project\Default\Module\Repositories\Contracts\ProjectOrderRepositoryContract;
use Project\Default\Module\Repositories\Contracts\ProjectPageRepositoryContract;
use Project\Default\Module\Repositories\Contracts\ProjectRepositoryContract;
use Project\Menu\Module\Repositories\Contracts\ProjectMenuRepositoryContract;
use Project\Product\Module\Repositories\Contracts\ProjectProductRepositoryContract;
use Throwable;

final readonly class ProjectRepository extends AbstractRepository implements ProjectRepositoryContract
{
    private array $defaultRelationships;

    public function __construct(
        public ProjectMenuRepositoryContract $menu,

        public ProjectPageRepositoryContract $page,
        public ProjectProductRepositoryContract $product,

        public ProjectBasketRepositoryContract $basket,

        public ProjectOrderRepositoryContract $order,
    ) {
        $this->defaultRelationships = [];
    }

    public function menu(): ProjectMenuRepositoryContract
    {
        return $this->menu;
    }

    public function page(): ProjectPageRepositoryContract
    {
        return $this->page;
    }

    public function product(): ProjectProductRepositoryContract
    {
        return $this->product;
    }

    public function basket(): ProjectBasketRepositoryContract
    {
        return $this->basket;
    }

    public function order(): ProjectOrderRepositoryContract
    {
        return $this->order;
    }

    // ---

    public function existsById(string $projectId): bool
    {
        return Project::query()->whereKey($projectId)->exists();
    }

    public function findById(string $projectId): Project
    {
        return Project::query()->whereKey($projectId)->first() ?? throw new ProjectNotFound();
    }

    public function load(Project $project, string|array $relationship = []): Project
    {
        if (is_string($relationship)) {
            $relationship = ! str_contains($relationship, ',') ? [$relationship] : explode(',', $relationship);
        }

        $relationship = array_map(static fn (string $element) => mb_trim($element), $relationship);

        $project->load(array_unique(array_merge($relationship, $this->defaultRelationships)));

        return $project;
    }

    public function fresh(Project $project): Project
    {
        $load = [];

        foreach ($this->defaultRelationships as $relationship) {
            $project->relationLoaded($relationship) && $load[] = $relationship;
        }

        ! blank($load) && $project->load($load);

        return $project;
    }

    public function create(CreateProjectData $data): Project
    {
        try {
            return DB::transaction(static function () use ($data): Project {
                /** @var Project $project */
                $project = Project::query()->create($data->toArray());

                $project->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ProjectLogTypeEnum::NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                return $project;
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProjectNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(Project $project, UpdateProjectData $data): void
    {
        try {
            DB::transaction(static function () use ($project, $data): void {
                $project->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ProjectLogTypeEnum::UPDATE,
                    ModelDictionary::FIELD_DATA => UpdateProjectLogData::from(['new_data' => $data]),
                ]);

                $project->update($data->toArray());
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProjectNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function delete(Project $project): void
    {
        try {
            DB::transaction(static function () use ($project): void {
                $project->logList()->create([ModelDictionary::FIELD_LOG_TYPE => ProjectLogTypeEnum::DELETE]);
                $project->delete();
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProjectNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function changeStatus(Project $project, ChangeStatusProjectData $data): void
    {
        try {
            DB::transaction(static function () use ($project, $data): void {
                $project->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ProjectLogTypeEnum::CHANGE_STATUS,
                    ModelDictionary::FIELD_DATA => ChangeStatusProjectLogData::from([
                        'old_status' => $project->{ProjectDictionary::FIELD_STATUS} ?? ProjectStatusEnum::default(),
                        'new_status' => $data->status,
                        'data' => $data->data,
                    ]),
                ]);

                $project->statusList()->create([
                    ModelDictionary::FIELD_STATUS => $data->status,
                    ModelDictionary::FIELD_STATUS_NOTES => $data->notes,
                ]);

                $project->forceFill([ProjectDictionary::FIELD_STATUS => $data->status])->save();
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProjectNotChangeStatus($e->getMessage(), previous: $e);
        }
    }
}
