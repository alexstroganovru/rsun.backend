<?php

declare(strict_types=1);

namespace Default\Page\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use DB;
use Default\Page\Module\Data\PageComponent\ChangeStatusPageComponentData;
use Default\Page\Module\Data\PageComponent\CreatePageComponentData;
use Default\Page\Module\Data\PageComponent\Log\ChangeStatusPageComponentLogData;
use Default\Page\Module\Data\PageComponent\Log\UpdatePageComponentLogData;
use Default\Page\Module\Data\PageComponent\UpdatePageComponentData;
use Default\Page\Module\Dictionaries\PageComponentDictionary;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Entities\PageComponent;
use Default\Page\Module\Enums\PageComponentLogTypeEnum;
use Default\Page\Module\Enums\PageComponentStatusEnum;
use Default\Page\Module\Exceptions\Entity\PageComponent\PageComponentNotChangeStatus;
use Default\Page\Module\Exceptions\Entity\PageComponent\PageComponentNotCreated;
use Default\Page\Module\Exceptions\Entity\PageComponent\PageComponentNotDeleted;
use Default\Page\Module\Exceptions\Entity\PageComponent\PageComponentNotFound;
use Default\Page\Module\Exceptions\Entity\PageComponent\PageComponentNotUpdated;
use Default\Page\Module\Repositories\Contracts\PageComponentRepositoryContract;
use Throwable;

final readonly class PageComponentRepository extends AbstractRepository implements PageComponentRepositoryContract
{
    private array $defaultRelationships;

    public function __construct()
    {
        $this->defaultRelationships = [];
    }

    public function existsById(Page $page, string $pageComponentId): bool
    {
        return $page->componentList()->whereKey($pageComponentId)->exists();
    }

    public function findById(Page $page, string $pageComponentId): PageComponent
    {
        return $page->componentList()->whereKey($pageComponentId)->first() ?? throw new PageComponentNotFound();
    }

    public function load(Page $page, PageComponent $pageComponent, string|array $relationship = []): PageComponent
    {
        $pageComponent = $this->findById($page, $pageComponent->getKey());

        if (is_string($relationship)) {
            $relationship = ! str_contains($relationship, ',') ? [$relationship] : explode(',', $relationship);
        }

        $relationship = collect($relationship)->map(static fn (string $element) => mb_trim($element))->all();

        $pageComponent->load(array_unique(array_merge($relationship, $this->defaultRelationships)));

        return $pageComponent;
    }

    public function fresh(Page $page, PageComponent $pageComponent): PageComponent
    {
        $pageComponent = $this->findById($page, $pageComponent->getKey());

        $load = [];

        foreach ($this->defaultRelationships as $relationship) {
            $pageComponent->relationLoaded($relationship) && $load[] = $relationship;
        }

        ! blank($load) && $pageComponent->load($load);

        return $pageComponent;
    }

    public function create(Page $page, CreatePageComponentData $data): PageComponent
    {
        try {
            return DB::transaction(static function () use ($page, $data): PageComponent {
                /** @var PageComponent $pageComponent */
                $pageComponent = $page->componentList()->create($data->toArray());

                $pageComponent->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => PageComponentLogTypeEnum::NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                return $pageComponent;
            });
        } catch (Throwable $e) {
            report($e);
            throw new PageComponentNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(Page $page, PageComponent $pageComponent, UpdatePageComponentData $data): void
    {
        $pageComponent = $this->findById($page, $pageComponent->getKey());

        try {
            DB::transaction(static function () use ($pageComponent, $data): void {
                $pageComponent->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => PageComponentLogTypeEnum::UPDATE,
                    ModelDictionary::FIELD_DATA => UpdatePageComponentLogData::from(['new_data' => $data]),
                ]);

                $pageComponent->update($data->toArray());
            });
        } catch (Throwable $e) {
            report($e);
            throw new PageComponentNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function delete(Page $page, PageComponent $pageComponent): void
    {
        $pageComponent = $this->findById($page, $pageComponent->getKey());

        try {
            DB::transaction(static function () use ($pageComponent): void {
                $pageComponent->logList()->create([ModelDictionary::FIELD_LOG_TYPE => PageComponentLogTypeEnum::DELETE]);
                $pageComponent->delete();
            });
        } catch (Throwable $e) {
            report($e);
            throw new PageComponentNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function changeStatus(
        Page $page,
        PageComponent $pageComponent,
        ChangeStatusPageComponentData $data
    ): void {
        $pageComponent = $this->findById($page, $pageComponent->getKey());

        try {
            DB::transaction(static function () use ($pageComponent, $data): void {
                $pageComponent->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => PageComponentLogTypeEnum::CHANGE_STATUS,
                    ModelDictionary::FIELD_DATA => ChangeStatusPageComponentLogData::from([
                        'old_status' => $pageComponent->{PageComponentDictionary::FIELD_STATUS} ?? PageComponentStatusEnum::default(),
                        'new_status' => $data->status,
                        'data' => $data->data,
                    ]),
                ]);

                $pageComponent->statusList()->create([
                    ModelDictionary::FIELD_STATUS => $data->status,
                    ModelDictionary::FIELD_STATUS_NOTES => $data->notes,
                ]);

                $pageComponent->forceFill([PageComponentDictionary::FIELD_STATUS => $data->status])->save();
            });
        } catch (Throwable $e) {
            report($e);
            throw new PageComponentNotChangeStatus($e->getMessage(), previous: $e);
        }
    }
}
