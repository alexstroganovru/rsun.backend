<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Entities;

use App\Models\AbstractStatusModel;
use Payment\Invoice\Module\Dictionaries\InvoiceDictionary;
use Payment\Invoice\Module\Enums\InvoiceStatusEnum;

/**
 * @mixin IdeHelperInvoiceStatus
 */
class InvoiceStatus extends AbstractStatusModel
{
    protected $table = InvoiceDictionary::TABLE_STATUS;

    protected function casts(): array
    {
        return [InvoiceDictionary::FIELD_STATUS => InvoiceStatusEnum::class];
    }
}
