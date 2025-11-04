<?php

declare(strict_types=1);

namespace Project\Menu\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use DB;
use Project\Default\Module\Entities\Project;
use Project\Menu\Module\Data\ProjectMenuElement\ChangeStatusProjectMenuElementData;
use Project\Menu\Module\Data\ProjectMenuElement\CreateProjectMenuElementData;
use Project\Menu\Module\Data\ProjectMenuElement\Log\ChangeStatusProjectMenuElementLogData;
use Project\Menu\Module\Data\ProjectMenuElement\Log\UpdateProjectMenuElementLogData;
use Project\Menu\Module\Data\ProjectMenuElement\UpdateProjectMenuElementData;
use Project\Menu\Module\Dictionaries\ProjectMenuDictionary;
use Project\Menu\Module\Dictionaries\ProjectMenuElementDictionary;
use Project\Menu\Module\Entities\ProjectMenu;
use Project\Menu\Module\Entities\ProjectMenuElement;
use Project\Menu\Module\Enums\ProjectMenuElementStatusEnum;
use Project\Menu\Module\Enums\ProjectMenuLogTypeEnum;
use Project\Menu\Module\Exceptions\Entity\ProjectMenuElement\ProjectMenuElementNotChangeStatus;
use Project\Menu\Module\Exceptions\Entity\ProjectMenuElement\ProjectMenuElementNotCreated;
use Project\Menu\Module\Exceptions\Entity\ProjectMenuElement\ProjectMenuElementNotDeleted;
use Project\Menu\Module\Exceptions\Entity\ProjectMenuElement\ProjectMenuElementNotFound;
use Project\Menu\Module\Exceptions\Entity\ProjectMenuElement\ProjectMenuElementNotUpdated;
use Project\Menu\Module\Repositories\Contracts\ProjectMenuElementRepositoryContract;
use Throwable;

final readonly class ProjectMenuElementRepository extends AbstractRepository implements ProjectMenuElementRepositoryContract
{
    private array $defaultRelationships;

    public function __construct()
    {
        $this->defaultRelationships = [];
    }

    public function existsById(
        Project $project,
        ProjectMenu $projectMenu,
        string $projectMenuElementId,
    ): bool {
        return ProjectMenuElement::query()
            ->where(ProjectMenuDictionary::FIELD_RELATION_ID, $projectMenu->getKey())
            ->whereKey($projectMenuElementId)
            ->exists();
    }

    public function findById(
        Project $project,
        ProjectMenu $projectMenu,
        string $projectMenuElementId,
    ): ProjectMenuElement {
        return ProjectMenuElement::query()
            ->where(ProjectMenuDictionary::FIELD_RELATION_ID, $projectMenu->getKey())
            ->whereKey($projectMenuElementId)->first() ?? throw new ProjectMenuElementNotFound();
    }

    public function load(
        Project $project,
        ProjectMenu $projectMenu,
        ProjectMenuElement $projectMenuElement,
        string|array $relationship = []
    ): ProjectMenuElement {
        $projectMenuElement = $this->findById($project, $projectMenu, $projectMenuElement->getKey());

        if (is_string($relationship)) {
            $relationship = ! str_contains($relationship, ',') ? [$relationship] : explode(',', $relationship);
        }

        $relationship = collect($relationship)->map(static fn (string $element) => mb_trim($element))->all();

        $projectMenuElement->load(array_unique(array_merge($relationship, $this->defaultRelationships)));

        return $projectMenuElement;
    }

    public function fresh(
        Project $project,
        ProjectMenu $projectMenu,
        ProjectMenuElement $projectMenuElement,
    ): ProjectMenuElement {
        return $this->findById($project, $projectMenu, $projectMenuElement->getKey());
    }

    public function create(
        Project $project,
        ProjectMenu $projectMenu,
        CreateProjectMenuElementData $data
    ): ProjectMenuElement {
        try {
            return DB::transaction(static function () use ($project, $projectMenu, $data): ProjectMenuElement {
                /** @var ProjectMenuElement $projectMenuElement */
                $projectMenuElement = $project->menuList()->findOrFail($projectMenu->getKey())
                    ?->elementList()->create($data->toArray());

                $projectMenu->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ProjectMenuLogTypeEnum::ELEMENT_NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                $projectMenu->clearElementListCache();

                return $projectMenuElement;
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProjectMenuElementNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(
        Project $project,
        ProjectMenu $projectMenu,
        ProjectMenuElement $projectMenuElement,
        UpdateProjectMenuElementData $data
    ): void {
        $projectMenuElement = $this->findById($project, $projectMenu, $projectMenuElement->getKey());

        try {
            DB::transaction(static function () use ($projectMenu, $projectMenuElement, $data): void {
                $projectMenu->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ProjectMenuLogTypeEnum::ELEMENT_UPDATE,
                    ModelDictionary::FIELD_DATA => UpdateProjectMenuElementLogData::from(['new_data' => $data]),
                ]);

                $projectMenuElement->update($data->toArray());

                $projectMenu->clearElementListCache();
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProjectMenuElementNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function delete(
        Project $project,
        ProjectMenu $projectMenu,
        ProjectMenuElement $projectMenuElement,
    ): void {
        $projectMenuElement = $this->findById($project, $projectMenu, $projectMenuElement->getKey());

        try {
            DB::transaction(static function () use ($projectMenu, $projectMenuElement): void {
                $projectMenu->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ProjectMenuLogTypeEnum::ELEMENT_DELETE,
                ]);
                $projectMenuElement->delete();

                $projectMenu->clearElementListCache();
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProjectMenuElementNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function changeStatus(
        Project $project,
        ProjectMenu $projectMenu,
        ProjectMenuElement $projectMenuElement,
        ChangeStatusProjectMenuElementData $data
    ): void {
        $projectMenuElement = $this->findById($project, $projectMenu, $projectMenuElement->getKey());

        try {
            DB::transaction(static function () use ($projectMenu, $projectMenuElement, $data): void {
                $projectMenu->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ProjectMenuLogTypeEnum::ELEMENT_CHANGE_STATUS,
                    ModelDictionary::FIELD_DATA => ChangeStatusProjectMenuElementLogData::from([
                        'old_status' => $projectMenuElement->{ProjectMenuElementDictionary::FIELD_STATUS} ?? ProjectMenuElementStatusEnum::default(),
                        'new_status' => $data->status,
                        'data' => $data->data,
                    ]),
                ]);

                $projectMenuElement->statusList()->create([
                    ModelDictionary::FIELD_STATUS => $data->status,
                    ModelDictionary::FIELD_STATUS_NOTES => $data->notes,
                ]);

                $projectMenuElement->forceFill([ProjectMenuElementDictionary::FIELD_STATUS => $data->status])->save();

                $projectMenu->clearElementListCache();
            });
        } catch (Throwable $e) {
            report($e);
            throw new ProjectMenuElementNotChangeStatus($e->getMessage(), previous: $e);
        }
    }
}
