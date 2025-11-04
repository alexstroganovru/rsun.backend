<?php

declare(strict_types=1);

namespace Default\Company\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractStatusModel;
use Default\Company\Module\Dictionaries\CompanyDictionary;
use Default\Company\Module\Enums\CompanyStatusEnum;

/**
 * @mixin IdeHelperCompanyStatus
 */
class CompanyStatus extends AbstractStatusModel
{
    protected $table = CompanyDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_STATUS => CompanyStatusEnum::class];
    }
}
