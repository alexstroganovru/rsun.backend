<?php

declare(strict_types=1);

namespace Default\Company\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Default\Company\Module\Dictionaries\CompanyDictionary;
use Default\Company\Module\Enums\CompanyLogTypeEnum;

/**
 * @mixin IdeHelperCompanyLog
 */
class CompanyLog extends AbstractLogModel
{
    protected $table = CompanyDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => CompanyLogTypeEnum::class];
    }
}
