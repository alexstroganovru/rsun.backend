<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Data\Invoice;

use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Data\AbstractData;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Enums\InvoiceTypeEnum;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="CreateInvoiceData",
 *
 *    @OA\Property(property="type", ref="#/components/schemas/InvoiceTypeEnum"),
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="description", type="string", nullable=true),
 * )
 */
class CreateInvoiceData extends AbstractData
{
    public function __construct(
        #[Required, Enum(InvoiceTypeEnum::class)]
        public readonly InvoiceTypeEnum $type = InvoiceTypeEnum::CASH,
        #[Nullable, StringType]
        public readonly ?string $title = null,
        #[Nullable, StringType]
        public readonly ?string $description = null,
    ) {}

    public static function fromEntity(Invoice $invoice): self
    {
        return self::from([
            'type' => $invoice->type,

            'title' => $invoice->title,
            'description' => $invoice->description,
        ]);
    }
}
