<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Data\InvoiceItem;

use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="DeleteInvoiceItemListData",
 *    required={"itemIdList"},
 *
 *    @OA\Property(property="itemIdList", type="array", @OA\Items(type="string", format="uuid")),
 * )
 */
final class DeleteInvoiceItemListData extends AbstractData
{
    public function __construct(
        #[Required, ArrayType('string', 'uuid')]
        public readonly ?array $itemIdList = null,
    ) {}
}
