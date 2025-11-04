<?php

declare(strict_types=1);

namespace Default\Component\Module\Entities\Category;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Default\Component\Module\Dictionaries\ComponentCategoryDictionary;
use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Component\Module\Entities\Contracts\Component as ComponentContract;
use Default\Component\Module\Entities\AbstractEntity;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Shop\Category\Module\Dictionaries\CategoryDictionary;

/**
 * @mixin IdeHelperComponentCategory
 */
class ComponentCategory extends AbstractEntity implements ComponentContract, HasLog
{
    use DeleteAt;
    use HasAlias;

    public const string MORPH_ALIAS = ComponentCategoryDictionary::MORPH_ALIAS;

    protected $table = ComponentCategoryDictionary::TABLE;

    protected $fillable = [
        CategoryDictionary::FIELD_RELATION_ID,

        ComponentCategoryDictionary::FIELD_TEMPLATE,
        ComponentCategoryDictionary::FIELD_PER_PAGE,
    ];

    protected $hidden = [
        ComponentCategoryDictionary::FIELD_ID,

        CategoryDictionary::FIELD_RELATION_ID,

        ModelDictionary::FIELD_CREATED_AT,
        ModelDictionary::FIELD_UPDATED_AT,
    ];

    public function logList(): HasMany
    {
        return $this->hasMany(ComponentCategoryLog::class, ComponentDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }

    protected function casts(): array
    {
        return [
            ComponentCategoryDictionary::FIELD_PER_PAGE => 'integer',

            ...parent::casts(),
        ];
    }
}
