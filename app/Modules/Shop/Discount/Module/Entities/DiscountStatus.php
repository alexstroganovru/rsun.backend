<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Entities;

use App\Models\AbstractStatusModel;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Discount\Module\Enums\DiscountStatusEnum;

/**
 * @mixin IdeHelperDiscountStatus
 */
class DiscountStatus extends AbstractStatusModel
{
    protected $table = DiscountDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [DiscountDictionary::FIELD_STATUS => DiscountStatusEnum::class];
    }
}
