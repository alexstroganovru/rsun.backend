<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Entities;

use App\Models\AbstractStatusModel;
use Shop\Brand\Module\Dictionaries\BrandDictionary;
use Shop\Brand\Module\Enums\BrandStatusEnum;

/**
 * @mixin IdeHelperBrandStatus
 */
class BrandStatus extends AbstractStatusModel
{
    protected $table = BrandDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [BrandDictionary::FIELD_STATUS => BrandStatusEnum::class];
    }
}
