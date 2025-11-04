<?php

declare(strict_types=1);

namespace Shop\Order\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Shop\Order\Module\Dictionaries\OrderDictionary;
use Shop\Order\Module\Enums\OrderLogTypeEnum;

/**
 * @mixin IdeHelperOrderLog
 */
class OrderLog extends AbstractLogModel
{
    protected $table = OrderDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => OrderLogTypeEnum::class];
    }
}
