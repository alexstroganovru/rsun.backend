<?php

declare(strict_types=1);

namespace App\Models;

use App\Dictionaries\ModelDictionary;
use App\Models\Traits\UseUuid;
use Illuminate\Database\Eloquent\Model as BaseModel;
use Staudenmeir\EloquentHasManyDeep\HasRelationships;

abstract class AbstractModel extends BaseModel
{
    use HasRelationships;
    use UseUuid;

    protected $guarded = [ModelDictionary::FIELD_ID];

    protected $hidden = [ModelDictionary::FIELD_ID, ModelDictionary::FIELD_PIVOT, 'laravel_through_key'];

    protected function casts(): array
    {
        return [
            ModelDictionary::FIELD_CREATED_AT => ModelDictionary::DATE_FORMAT,
            ModelDictionary::FIELD_UPDATED_AT => ModelDictionary::DATE_FORMAT,
        ];
    }
}
