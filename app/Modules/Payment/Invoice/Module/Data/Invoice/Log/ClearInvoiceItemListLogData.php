<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Data\Invoice\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="ClearInvoiceItemListLogData",
 *    required={"invoiceItemIdList"},
 *
 *    @OA\Property(property="invoiceItemIdList", type="array", @OA\Items(type="string", format="uuid")),
 * )
 */
class ClearInvoiceItemListLogData extends DeleteInvoiceItemListLogData implements LogDataContract {}
