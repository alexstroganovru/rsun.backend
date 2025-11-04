<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Data\Invoice\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="DeleteInvoiceItemListLogData",
 *    required={"invoiceItemIdList"},
 *
 *    @OA\Property(property="invoiceItemIdList", type="array", @OA\Items(type="string")),
 * )
 */
class DeleteInvoiceItemListLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, ArrayType('string')]
        public readonly array $invoiceItemIdList,
    ) {}
}
