<?php

declare(strict_types=1);

namespace Project\Menu\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use DB;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Data\ProjectMenu\ChangeStatusProjectMenuData;
use Project\Menu\Module\Data\ProjectMenu\CreateProjectMenuData;
use Project\Menu\Module\Data\ProjectMenu\Log\ChangeStatusProjectMenuLogData;
use Project\Menu\Module\Data\ProjectMenu\Log\UpdateProjectMenuLogData;
use Project\Menu\Module\Data\ProjectMenu\UpdateProjectMenuData;
use Project\Menu\Module\Dictionaries\ProjectMenuDictionary;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Enums\ProjectMenuLogTypeEnum;
use Project\Menu\Module\Enums\ProjectMenuStatusEnum;
use Project\Menu\Module\Exceptions\Entity\ProjectMenu\ProjectMenuNotChangeStatus;
use Project\Menu\Module\Exceptions\Entity\ProjectMenu\ProjectMenuNotCreated;
use Project\Menu\Module\Exceptions\Entity\ProjectMenu\ProjectMenuNotDeleted;
use Project\Menu\Module\Exceptions\Entity\ProjectMenu\ProjectMenuNotFound;
use Project\Menu\Module\Exceptions\Entity\ProjectMenu\ProjectMenuNotUpdated;
use Project\Menu\Module\Repositories\Contracts\ProjectMenuElementRepositoryContract;
use Project\Menu\Module\Repositories\Contracts\ProjectMenuRepositoryContract;
use Throwable;

final readonly class ProjectMenuRepository extends AbstractRepository implements ProjectMenuRepositoryContract
{
    private array $defaultRelationships;

    public function __construct(
        public ProjectMenuElementRepositoryContract $element
    ) {
        $this->defaultRelationships = [];
    }

    public function element(): ProjectMenuElementRepositoryContract
    {
        return $this->element;
    }

    // ---

    public function existsById(Project $project, string $projectMenuId): bool
    {
        return $project->menuList()->whereKey($projectMenuId)->exists();
    }

    public function existsBySlug(Project $project, string $slug): bool
    {
        return $project->menuList()->where(UrlDictionary::FIELD_SLUG, $slug)->exists();
    }

    public function findById(Project $project, string $projectMenuId): ProjectMenu
    {
        return $project->menuList()->whereKey($projectMenuId)->first() ?? throw new ProjectMenuNotFound();
    }

    public function findBySlug(Project $project, string $slug): ProjectMenu
    {
        return $project->menuList()->where(UrlDictionary::FIELD_SLUG, $slug)
            ->first() ?? throw new ProjectMenuNotFound();
    }

    public function load(Project $project, ProjectMenu $projectMenu, string|array $relationship = []): ProjectMenu
    {
        $projectMenu = $this->findById($project, $projectMenu->getKey());

        if (is_string($relationship)) {
            $relationship = ! str_contains($relationship, ',') ? [$relationship] : explode(',', $relationship);
        }

        $relationship = collect($relationship)->map(static fn (string $element) => mb_trim($element))->all();

        $projectMenu->load(array_unique(array_merge($relationship, $this->defaultRelationships)));

        return $projectMenu;
    }

    public function fresh(Project $project, ProjectMenu $projectMenu): ProjectMenu
    {
        return $this->findById($project, $projectMenu->getKey());
    }

    public function create(Project $project, CreateProjectMenuData $data): ProjectMenu
    {
        try {
            return DB::transaction(static function () use ($project, $data): ProjectMenu {
                /** @var ProjectMenu $projectMenu */
                $projectMenu = $project->menuList()->create($data->toArray());

                $projectMenu->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ProjectMenuLogTypeEnum::NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                return $projectMenu;
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProjectMenuNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(Project $project, ProjectMenu $projectMenu, UpdateProjectMenuData $data): void
    {
        $projectMenu = $this->findById($project, $projectMenu->getKey());

        try {
            DB::transaction(static function () use ($projectMenu, $data): void {
                $projectMenu->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ProjectMenuLogTypeEnum::UPDATE,
                    ModelDictionary::FIELD_DATA => UpdateProjectMenuLogData::from(['new_data' => $data]),
                ]);

                $dataArray = $data->toArray();
                if ($data->slug === null) {
                    unset($dataArray[UrlDictionary::FIELD_SLUG]);
                }

                $projectMenu->update($dataArray);
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProjectMenuNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function delete(Project $project, ProjectMenu $projectMenu): void
    {
        $projectMenu = $this->findById($project, $projectMenu->getKey());

        try {
            DB::transaction(static function () use ($projectMenu): void {
                $projectMenu->logList()->create([ModelDictionary::FIELD_LOG_TYPE => ProjectMenuLogTypeEnum::DELETE]);
                $projectMenu->delete();
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProjectMenuNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function changeStatus(Project $project, ProjectMenu $projectMenu, ChangeStatusProjectMenuData $data): void
    {
        $projectMenu = $this->findById($project, $projectMenu->getKey());

        try {
            DB::transaction(static function () use ($projectMenu, $data): void {
                $projectMenu->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ProjectMenuLogTypeEnum::CHANGE_STATUS,
                    ModelDictionary::FIELD_DATA => ChangeStatusProjectMenuLogData::from([
                        'old_status' => $projectMenu->{ProjectMenuDictionary::FIELD_STATUS} ?? ProjectMenuStatusEnum::default(),
                        'new_status' => $data->status,
                        'data' => $data->data,
                    ]),
                ]);

                $projectMenu->statusList()->create([
                    ModelDictionary::FIELD_STATUS => $data->status,
                    ModelDictionary::FIELD_STATUS_NOTES => $data->notes,
                ]);

                $projectMenu->forceFill([ProjectMenuDictionary::FIELD_STATUS => $data->status])->save();
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProjectMenuNotChangeStatus($e->getMessage(), previous: $e);
        }
    }
}
