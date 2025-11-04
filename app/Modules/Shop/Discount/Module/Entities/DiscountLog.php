<?php

declare(strict_types=1);

namespace Shop\Discount\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Shop\Discount\Module\Dictionaries\DiscountDictionary;
use Shop\Discount\Module\Enums\DiscountLogTypeEnum;

/**
 * @mixin IdeHelperDiscountLog
 */
class DiscountLog extends AbstractLogModel
{
    protected $table = DiscountDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => DiscountLogTypeEnum::class];
    }
}
