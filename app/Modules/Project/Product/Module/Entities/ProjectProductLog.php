<?php

declare(strict_types=1);

namespace Project\Product\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Project\Product\Module\Dictionaries\ProjectProductDictionary;
use Project\Product\Module\Enums\ProjectProductLogTypeEnum;

/**
 * @mixin IdeHelperProjectProductLog
 */
class ProjectProductLog extends AbstractLogModel
{
    protected $table = ProjectProductDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => ProjectProductLogTypeEnum::class];
    }
}
