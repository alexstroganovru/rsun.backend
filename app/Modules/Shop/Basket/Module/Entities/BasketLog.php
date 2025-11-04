<?php

declare(strict_types=1);

namespace Shop\Basket\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Shop\Basket\Module\Dictionaries\BasketDictionary;
use Shop\Basket\Module\Enums\BasketLogTypeEnum;

/**
 * @mixin IdeHelperBasketLog
 */
class BasketLog extends AbstractLogModel
{
    protected $table = BasketDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => BasketLogTypeEnum::class];
    }
}
