<?php

declare(strict_types=1);

namespace Default\Component\Module\Entities\Multi;

use App\Dictionaries\ModelDictionary;
use App\Models\Contracts\HasLog;
use App\Models\Traits\Date\DeleteAt;
use App\Models\Traits\HasAlias;
use Default\Component\Module\Dictionaries\ComponentDictionary;
use Default\Component\Module\Dictionaries\ComponentMultiDictionary;
use Default\Component\Module\Entities\Contracts\Component as ComponentContract;
use Default\Component\Module\Entities\AbstractEntity;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @mixin IdeHelperComponentMulti
 */
class ComponentMulti extends AbstractEntity implements ComponentContract, HasLog
{
    use DeleteAt;
    use HasAlias;

    public const string MORPH_ALIAS = ComponentMultiDictionary::MORPH_ALIAS;

    protected $table = ComponentMultiDictionary::TABLE;

    protected $fillable = [ComponentMultiDictionary::FIELD_TEMPLATE];

    protected $hidden = [
        ComponentMultiDictionary::FIELD_ID,

        ModelDictionary::FIELD_CREATED_AT,
        ModelDictionary::FIELD_UPDATED_AT,
    ];

    public function logList(): HasMany
    {
        return $this->hasMany(ComponentMultiLog::class, ComponentDictionary::FIELD_RELATION_ID)->latest();
    }

    public function lastLog(): HasOne
    {
        return $this->logList()->one();
    }
}
