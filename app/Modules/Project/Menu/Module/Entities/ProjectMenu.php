<?php

declare(strict_types=1);

namespace Project\Menu\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Contracts\HasStatus;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use App\Models\Traits\Slug\HasSlug;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Kalnoy\Nestedset\Collection;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Menu\Database\Factories\ProjectMenuFactory;
use Project\Menu\Module\Dictionaries\ProjectMenuDictionary;
use Project\Menu\Module\Enums\ProjectMenuStatusEnum;
use Project\Menu\Module\Events\ProjectMenuCreated;

/**
 * @mixin IdeHelperProjectMenu
 */
class ProjectMenu extends AbstractEntity implements HasLog, HasStatus
{
    use DeleteAt;
    use HasAlias;
    use HasFactory;
    use HasSlug;
    use Traits\ProjectMenuCaching;

    public const string MORPH_ALIAS = ProjectMenuDictionary::MORPH_ALIAS;

    protected $table = ProjectMenuDictionary::TABLE;

    protected $fillable = [
        ProjectMenuDictionary::FIELD_TITLE,
        ProjectMenuDictionary::FIELD_ANNOTATION,
    ];

    protected $hidden = [
        ProjectMenuDictionary::FIELD_ID,
        ProjectDictionary::FIELD_RELATION_ID,

        ModelDictionary::FIELD_PIVOT,
    ];

    protected $dispatchesEvents = [ModelDictionary::EVENT_BASE_CREATED => ProjectMenuCreated::class];

    protected $appends = [ProjectMenuDictionary::FIELD_APPENDS_ELEMENT_LIST];

    protected $with = [ProjectMenuDictionary::RELATIONSHIP_ELEMENT_LIST];

    public function getProjectId(): string
    {
        return $this->getAttribute(ProjectDictionary::FIELD_RELATION_ID);
    }

    public function canMassChangeSlug(): bool
    {
        return true;
    }

    public function getFieldBySlug(): string|int
    {
        return ProjectMenuDictionary::FIELD_TITLE;
    }

    public function getElementListAttribute(): ?Collection
    {
        $elementList = $this->generateElementListCache();

        $this->setRelation(ProjectMenuDictionary::RELATIONSHIP_ELEMENT_LIST, $elementList);

        return $elementList;
    }

    public function statusList(): HasMany
    {
        return $this->hasMany(ProjectMenuStatus::class, ProjectMenuDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastStatus(): HasOne
    {
        return $this->statusList()->one();
    }

    public function logList(): HasMany
    {
        return $this->hasMany(ProjectMenuLog::class, ProjectMenuDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    public function elementList(): HasMany
    {
        return $this->hasMany(ProjectMenuElement::class, ProjectMenuDictionary::FIELD_RELATION_ID)->defaultOrder();
    }

    protected function casts(): array
    {
        return [
            ProjectMenuDictionary::FIELD_STATUS => ProjectMenuStatusEnum::class,

            ...parent::casts(),
        ];
    }

    protected static function newFactory(): ProjectMenuFactory
    {
        return ProjectMenuFactory::new();
    }
}
