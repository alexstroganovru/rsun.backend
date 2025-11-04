<?php

declare(strict_types=1);

namespace Default\Component\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Contracts\HasStatus;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use App\Models\Traits\HasParent;
use App\Models\Traits\Slug\HasSlug;
use Default\Component\Database\Factories\ComponentGroupFactory;
use Default\Component\Module\Dictionaries\ComponentGroupDictionary;
use Default\Component\Module\Enums\ComponentGroupStatusEnum;
use Default\Component\Module\Events\ComponentGroupCreated;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @mixin IdeHelperComponentGroup
 */
class ComponentGroup extends AbstractEntity implements HasLog, HasStatus
{
    use DeleteAt;
    use HasAlias;
    use HasFactory;
    use HasParent;
    use HasSlug;

    public const string MORPH_ALIAS = ComponentGroupDictionary::MORPH_ALIAS;

    protected $table = ComponentGroupDictionary::TABLE;

    protected $fillable = [
        ComponentGroupDictionary::FIELD_TITLE,
        ComponentGroupDictionary::FIELD_ANNOTATION,
    ];

    protected $hidden = [
        ComponentGroupDictionary::FIELD_ID,
        ComponentGroupDictionary::FIELD_PARENT_ID,

        ModelDictionary::FIELD_PIVOT,
    ];

    protected $with = [ComponentGroupDictionary::RELATIONSHIP_COMPONENT_LIST];

    protected $dispatchesEvents = [ModelDictionary::EVENT_BASE_CREATED => ComponentGroupCreated::class];

    public function canMassChangeSlug(): bool
    {
        return true;
    }

    public function getFieldBySlug(): string|int
    {
        return ComponentGroupDictionary::FIELD_TITLE;
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(ComponentGroupStatus::class, ComponentGroupDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(ComponentGroupLog::class, ComponentGroupDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    public function componentList(): HasMany
    {
        return $this->hasMany(Component::class, ComponentGroupDictionary::FIELD_RELATION_ID);
    }

    protected function casts(): array
    {
        return [
            ComponentGroupDictionary::FIELD_STATUS => ComponentGroupStatusEnum::class,

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): ComponentGroupFactory
    {
        return ComponentGroupFactory::new();
    }
}
