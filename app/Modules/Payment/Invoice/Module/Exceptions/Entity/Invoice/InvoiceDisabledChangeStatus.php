<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Exceptions\Entity\Invoice;

use App\Exceptions\Entity\AbstractEntityNotChangeStatus;

final class InvoiceDisabledChangeStatus extends AbstractEntityNotChangeStatus {}
