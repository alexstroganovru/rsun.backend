<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Actions;

use Payment\Invoice\Module\Data\Invoice\CreateInvoiceData;
use Payment\Invoice\Module\Entities\Invoice;

final class CreateInvoiceAction extends AbstractAction
{
    public function __construct(public CreateInvoiceData $data)
    {
        parent::__construct();
    }

    public function handle(): Invoice
    {
        return $this->repository->create($this->data);
    }
}
