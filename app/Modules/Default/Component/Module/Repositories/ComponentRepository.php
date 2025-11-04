<?php

declare(strict_types=1);

namespace Default\Component\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use DB;
use Default\Component\Module\Data\Component\ChangeStatusComponentData;
use Default\Component\Module\Data\Component\CreateComponentData;
use Default\Component\Module\Data\Component\Log\ChangeStatusComponentLogData;
use Default\Component\Module\Data\Component\Log\UpdateComponentLogData;
use Default\Component\Module\Data\Component\UpdateComponentData;
use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Component\Module\Entities\Component;
use Default\Component\Module\Enums\ComponentLogTypeEnum;
use Default\Component\Module\Enums\ComponentStatusEnum;
use Default\Component\Module\Exceptions\Entity\Component\ComponentNotChangeStatus;
use Default\Component\Module\Exceptions\Entity\Component\ComponentNotCreated;
use Default\Component\Module\Exceptions\Entity\Component\ComponentNotDeleted;
use Default\Component\Module\Exceptions\Entity\Component\ComponentNotFound;
use Default\Component\Module\Exceptions\Entity\Component\ComponentNotUpdated;
use Default\Component\Module\Repositories\Contracts\ComponentGroupRepositoryContract;
use Default\Component\Module\Repositories\Contracts\ComponentRepositoryContract;
use Throwable;

final readonly class ComponentRepository extends AbstractRepository implements ComponentRepositoryContract
{
    private array $defaultRelationships;

    public function __construct(
        public ComponentGroupRepositoryContract $group,
    ) {
        $this->defaultRelationships = [];
    }

    public function group(): ComponentGroupRepositoryContract
    {
        return $this->group;
    }

    // ---

    public function existsById(string $componentId): bool
    {
        return Component::query()->whereKey($componentId)->exists();
    }

    public function existsBySlug(string $slug): bool
    {
        return Component::query()->where(ModelDictionary::FIELD_SLUG, $slug)->exists();
    }

    public function findById(string $componentId): Component
    {
        return Component::query()->whereKey($componentId)->first() ?? throw new ComponentNotFound();
    }

    public function findBySlug(string $slug): Component
    {
        return Component::query()->where(ModelDictionary::FIELD_SLUG, $slug)->first() ?? throw new ComponentNotFound();
    }

    public function load(Component $component, string|array $relationship = []): Component
    {
        if (is_string($relationship)) {
            $relationship = ! str_contains($relationship, ',') ? [$relationship] : explode(',', $relationship);
        }

        $relationship = collect($relationship)->map(static fn (string $element) => mb_trim($element))->all();

        $component->load(array_unique(array_merge($relationship, $this->defaultRelationships)));

        return $component;
    }

    public function fresh(Component $component): Component
    {
        return $component->fresh();
    }

    public function create(CreateComponentData $data): Component
    {
        try {
            return DB::transaction(static function () use ($data): Component {
                /** @var Component $component */
                $component = Component::query()->create($data->toArray());

                $component->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ComponentLogTypeEnum::NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                return $component;
            });
        } catch (Throwable $e) {
            report($e);
            throw new ComponentNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(Component $component, UpdateComponentData $data): void
    {
        try {
            DB::transaction(static function () use ($component, $data): void {
                $component->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ComponentLogTypeEnum::UPDATE,
                    ModelDictionary::FIELD_DATA => UpdateComponentLogData::from(['new_data' => $data]),
                ]);

                $dataArray = $data->toArray();
                if ($data->slug === null) {
                    unset($dataArray[ModelDictionary::FIELD_SLUG]);
                }

                $component->update($dataArray);
            });
        } catch (Throwable $e) {
            report($e);
            throw new ComponentNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function delete(Component $component): void
    {
        try {
            DB::transaction(static function () use ($component): void {
                $component->logList()->create([ModelDictionary::FIELD_LOG_TYPE => ComponentLogTypeEnum::DELETE]);
                $component->delete();
            });
        } catch (Throwable $e) {
            report($e);
            throw new ComponentNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function changeStatus(Component $component, ChangeStatusComponentData $data): void
    {
        try {
            DB::transaction(static function () use ($component, $data): void {
                $component->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ComponentLogTypeEnum::CHANGE_STATUS,
                    ModelDictionary::FIELD_DATA => ChangeStatusComponentLogData::from([
                        'old_status' => $component->{ComponentDictionary::FIELD_STATUS} ?? ComponentStatusEnum::default(),
                        'new_status' => $data->status,
                        'data' => $data->data,
                    ]),
                ]);

                $component->statusList()->create([
                    ModelDictionary::FIELD_STATUS => $data->status,
                    ModelDictionary::FIELD_STATUS_NOTES => $data->notes,
                ]);

                $component->forceFill([ComponentDictionary::FIELD_STATUS => $data->status])->save();
            });
        } catch (Throwable $e) {
            report($e);
            throw new ComponentNotChangeStatus($e->getMessage(), previous: $e);
        }
    }
}
