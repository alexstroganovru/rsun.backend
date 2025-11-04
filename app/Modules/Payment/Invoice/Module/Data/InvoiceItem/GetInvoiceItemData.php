<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Data\InvoiceItem;

use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="GetInvoiceItemData",
 *
 *    @OA\Property(property="invoiceItemId", type="string", format="uuid", nullable=true),
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="productId", type="string", format="uuid", nullable=true),
 * )
 */
final class GetInvoiceItemData extends AbstractData
{
    public function __construct(
        #[Nullable, Uuid]
        public readonly ?string $invoiceItemId = null,

        #[Nullable, StringType]
        public readonly ?string $title = null,
        #[Nullable, Uuid]
        public readonly ?string $productId = null,
    ) {}
}
