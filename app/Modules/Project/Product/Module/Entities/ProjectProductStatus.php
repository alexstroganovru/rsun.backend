<?php

declare(strict_types=1);

namespace Project\Product\Module\Entities;

use App\Models\AbstractStatusModel;
use Project\Product\Module\Dictionaries\ProjectProductDictionary;
use Project\Product\Module\Enums\ProjectProductStatusEnum;

/**
 * @mixin IdeHelperProjectProductStatus
 */
class ProjectProductStatus extends AbstractStatusModel
{
    protected $table = ProjectProductDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [ProjectProductDictionary::FIELD_STATUS => ProjectProductStatusEnum::class];
    }
}
