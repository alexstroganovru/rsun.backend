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

/**
 * @OA\Schema(
 *    schema="CreateOrderInvoiceData",
 *
 *    @OA\Property(property="type", ref="#/components/schemas/InvoiceTypeEnum"),
 *    @OA\Property(property="title", type="string", nullable=true),
 * )
 */
final class CreateOrderInvoiceData extends AbstractData
{
    public function __construct(
        #[Required, Enum(InvoiceTypeEnum::class)]
        public readonly InvoiceTypeEnum $type = InvoiceTypeEnum::CASH,
        #[Nullable, StringType]
        public readonly ?string $title = null,
    ) {}
}
