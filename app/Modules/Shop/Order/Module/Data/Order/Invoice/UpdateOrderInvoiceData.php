<?php

declare(strict_types=1);

namespace Shop\Order\Module\Data\Order\Invoice;

use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Enums\InvoiceTypeEnum;
use Shop\Order\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="UpdateOrderInvoiceData",
 *
 *    @OA\Property(property="invoiceId", type="string", format="uuid"),
 *    @OA\Property(property="type", ref="#/components/schemas/InvoiceTypeEnum"),
 *    @OA\Property(property="title", type="string", nullable=true),
 * )
 */
final class UpdateOrderInvoiceData extends AbstractData
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $invoiceId,

        #[Required, Enum(InvoiceTypeEnum::class)]
        public readonly InvoiceTypeEnum $type = InvoiceTypeEnum::CASH,
        #[Nullable, StringType]
        public readonly ?string $title = null,
    ) {}
}
