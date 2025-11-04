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
use Default\Component\Database\Factories\ComponentFactory;
use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Component\Module\Dictionaries\ComponentGroupDictionary;
use Default\Component\Module\Enums\ComponentStatusEnum;
use Default\Component\Module\Enums\ComponentTypeEnum;
use Default\Component\Module\Events\ComponentCreated;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @mixin IdeHelperComponent
 */
class Component extends AbstractEntity implements HasLog, HasStatus
{
    use DeleteAt;
    use HasAlias;
    use HasFactory;
    use HasParent;
    use HasSlug;

    public const string MORPH_ALIAS = ComponentDictionary::MORPH_ALIAS;

    protected $table = ComponentDictionary::TABLE;

    protected $fillable = [
        ComponentGroupDictionary::FIELD_RELATION_ID,

        ComponentDictionary::FIELD_TYPE,
        ComponentDictionary::FIELD_TITLE,
        ComponentDictionary::FIELD_ANNOTATION,
    ];

    protected $hidden = [
        ComponentGroupDictionary::FIELD_RELATION_ID,

        ComponentDictionary::FIELD_ID,
        ComponentDictionary::FIELD_PARENT_ID,

        ModelDictionary::FIELD_PIVOT,
    ];

    protected $dispatchesEvents = [ModelDictionary::EVENT_BASE_CREATED => ComponentCreated::class];

    public function statusList(): HasMany
    {
        return $this->hasMany(ComponentStatus::class, ComponentDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(ComponentLog::class, ComponentDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    public function group(): BelongsTo
    {
        return $this->belongsTo(ComponentGroup::class, ComponentGroupDictionary::FIELD_RELATION_ID);
    }

    protected function casts(): array
    {
        return [
            ComponentDictionary::FIELD_TYPE => ComponentTypeEnum::class,

            ComponentDictionary::FIELD_STATUS => ComponentStatusEnum::class,

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): ComponentFactory
    {
        return ComponentFactory::new();
    }
}
