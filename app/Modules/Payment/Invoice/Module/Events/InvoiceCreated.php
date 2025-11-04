<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;
use Payment\Invoice\Module\Dictionaries\InvoiceDictionary;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Enums\InvoiceStatusEnum;

final class InvoiceCreated
{
    use Dispatchable;
    use SerializesModels;

    public function __construct(Invoice $invoice)
    {
        $invoice->statusList()->create([InvoiceDictionary::FIELD_STATUS => InvoiceStatusEnum::default()]);
    }
}
