<?php

declare(strict_types=1);

namespace Default\Component\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use DB;
use Default\Component\Module\Data\ComponentGroup\ChangeStatusComponentGroupData;
use Default\Component\Module\Data\ComponentGroup\CreateComponentGroupData;
use Default\Component\Module\Data\ComponentGroup\Log\ChangeStatusComponentGroupLogData;
use Default\Component\Module\Data\ComponentGroup\Log\UpdateComponentGroupLogData;
use Default\Component\Module\Data\ComponentGroup\UpdateComponentGroupData;
use Default\Component\Module\Dictionaries\ComponentGroupDictionary;
use Default\Component\Module\Entities\ComponentGroup;
use Default\Component\Module\Enums\ComponentGroupLogTypeEnum;
use Default\Component\Module\Enums\ComponentGroupStatusEnum;
use Default\Component\Module\Exceptions\Entity\ComponentGroup\ComponentGroupNotChangeStatus;
use Default\Component\Module\Exceptions\Entity\ComponentGroup\ComponentGroupNotCreated;
use Default\Component\Module\Exceptions\Entity\ComponentGroup\ComponentGroupNotDeleted;
use Default\Component\Module\Exceptions\Entity\ComponentGroup\ComponentGroupNotFound;
use Default\Component\Module\Exceptions\Entity\ComponentGroup\ComponentGroupNotUpdated;
use Default\Component\Module\Repositories\Contracts\ComponentGroupRepositoryContract;
use Throwable;

final readonly class ComponentGroupRepository extends AbstractRepository implements ComponentGroupRepositoryContract
{
    private array $defaultRelationships;

    public function __construct()
    {
        $this->defaultRelationships = [];
    }

    public function existsById(string $componentGroupId): bool
    {
        return ComponentGroup::query()->whereKey($componentGroupId)->exists();
    }

    public function existsBySlug(string $slug): bool
    {
        return ComponentGroup::query()->where(ModelDictionary::FIELD_SLUG, $slug)->exists();
    }

    public function findById(string $componentGroupId): ComponentGroup
    {
        return ComponentGroup::query()->whereKey($componentGroupId)->first() ?? throw new ComponentGroupNotFound();
    }

    public function findBySlug(string $slug): ComponentGroup
    {
        return ComponentGroup::query()->where(ModelDictionary::FIELD_SLUG, $slug)->first() ?? throw new ComponentGroupNotFound();
    }

    public function load(ComponentGroup $componentGroup, string|array $relationship = []): ComponentGroup
    {
        if (is_string($relationship)) {
            $relationship = ! str_contains($relationship, ',') ? [$relationship] : explode(',', $relationship);
        }

        $relationship = collect($relationship)->map(static fn (string $element) => mb_trim($element))->all();

        $componentGroup->load(array_unique(array_merge($relationship, $this->defaultRelationships)));

        return $componentGroup;
    }

    public function fresh(ComponentGroup $componentGroup): ComponentGroup
    {
        return $componentGroup->fresh();
    }

    public function create(CreateComponentGroupData $data): ComponentGroup
    {
        try {
            return DB::transaction(static function () use ($data): ComponentGroup {
                /** @var ComponentGroup $componentGroup */
                $componentGroup = ComponentGroup::query()->create($data->toArray());

                $componentGroup->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ComponentGroupLogTypeEnum::NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                return $componentGroup;
            });
        } catch (Throwable $e) {
            report($e);
            throw new ComponentGroupNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(ComponentGroup $componentGroup, UpdateComponentGroupData $data): void
    {
        try {
            DB::transaction(static function () use ($componentGroup, $data): void {
                $componentGroup->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ComponentGroupLogTypeEnum::UPDATE,
                    ModelDictionary::FIELD_DATA => UpdateComponentGroupLogData::from(['new_data' => $data]),
                ]);

                $dataArray = $data->toArray();
                if ($data->slug === null) {
                    unset($dataArray[ModelDictionary::FIELD_SLUG]);
                }

                $componentGroup->update($dataArray);
            });
        } catch (Throwable $e) {
            report($e);
            throw new ComponentGroupNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function delete(ComponentGroup $componentGroup): void
    {
        try {
            DB::transaction(static function () use ($componentGroup): void {
                $componentGroup->logList()->create([ModelDictionary::FIELD_LOG_TYPE => ComponentGroupLogTypeEnum::DELETE]);
                $componentGroup->delete();
            });
        } catch (Throwable $e) {
            report($e);
            throw new ComponentGroupNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function changeStatus(ComponentGroup $componentGroup, ChangeStatusComponentGroupData $data): void
    {
        try {
            DB::transaction(static function () use ($componentGroup, $data): void {
                $componentGroup->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => ComponentGroupLogTypeEnum::CHANGE_STATUS,
                    ModelDictionary::FIELD_DATA => ChangeStatusComponentGroupLogData::from([
                        'old_status' => $componentGroup->{ComponentGroupDictionary::FIELD_STATUS} ?? ComponentGroupStatusEnum::default(),
                        'new_status' => $data->status,
                        'data' => $data->data,
                    ]),
                ]);

                $componentGroup->statusList()->create([
                    ModelDictionary::FIELD_STATUS => $data->status,
                    ModelDictionary::FIELD_STATUS_NOTES => $data->notes,
                ]);

                $componentGroup->forceFill([ComponentGroupDictionary::FIELD_STATUS => $data->status])->save();
            });
        } catch (Throwable $e) {
            report($e);
            throw new ComponentGroupNotChangeStatus($e->getMessage(), previous: $e);
        }
    }
}
