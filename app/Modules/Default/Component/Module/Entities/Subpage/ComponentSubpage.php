<?php

declare(strict_types=1);

namespace Default\Component\Module\Entities\Subpage;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Component\Module\Dictionaries\ComponentSubpageDictionary;
use Default\Component\Module\Entities\Contracts\Component as ComponentContract;
use Default\Component\Module\Entities\AbstractEntity;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @mixin IdeHelperComponentSubpage
 */
class ComponentSubpage extends AbstractEntity implements ComponentContract, HasLog
{
    use DeleteAt;
    use HasAlias;

    public const string MORPH_ALIAS = ComponentSubpageDictionary::MORPH_ALIAS;

    protected $table = ComponentSubpageDictionary::TABLE;

    protected $fillable = [ComponentSubpageDictionary::FIELD_TEMPLATE];

    protected $hidden = [
        ComponentSubpageDictionary::FIELD_ID,

        ModelDictionary::FIELD_CREATED_AT,
        ModelDictionary::FIELD_UPDATED_AT,
    ];

    public function logList(): HasMany
    {
        return $this->hasMany(ComponentSubpageLog::class, ComponentDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }
}
