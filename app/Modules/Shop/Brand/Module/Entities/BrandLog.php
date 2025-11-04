<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Shop\Brand\Module\Dictionaries\BrandDictionary;
use Shop\Brand\Module\Enums\BrandLogTypeEnum;

/**
 * @mixin IdeHelperBrandLog
 */
class BrandLog extends AbstractLogModel
{
    protected $table = BrandDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => BrandLogTypeEnum::class];
    }
}
