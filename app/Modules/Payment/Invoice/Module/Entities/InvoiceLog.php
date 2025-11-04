<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Entities;

use App\Dictionaries\ModelDictionary;
use App\Models\AbstractLogModel;
use Payment\Invoice\Module\Dictionaries\InvoiceDictionary;
use Payment\Invoice\Module\Enums\InvoiceLogTypeEnum;

/**
 * @mixin IdeHelperInvoiceLog
 */
class InvoiceLog extends AbstractLogModel
{
    protected $table = InvoiceDictionary::TABLE_LOG;

    protected function casts(): array
    {
        return [...parent::casts(), ModelDictionary::FIELD_LOG_TYPE => InvoiceLogTypeEnum::class];
    }
}
