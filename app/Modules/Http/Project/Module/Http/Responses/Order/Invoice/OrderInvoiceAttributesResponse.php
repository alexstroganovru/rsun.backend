<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Order\Invoice;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Enums\InvoiceTypeEnum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Numeric;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="OrderInvoiceAttributesResponse",
 *
 *    @OA\Property(property="type", ref="#/components/schemas/InvoiceTypeEnum"),
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="description", type="string", nullable=true),
 *    @OA\Property(property="amount", type="double", default=0),
 * )
 */
class OrderInvoiceAttributesResponse extends AbstractResponse
{
    public function __construct(
        #[Required, StringType]
        public readonly InvoiceTypeEnum $type,
        #[Nullable, StringType]
        public readonly ?string $title = null,
        #[Nullable, StringType]
        public readonly ?string $description = null,
        #[Required, Numeric]
        public readonly float $amount = 0,
    ) {}

    public static function fromEntity(Invoice $invoice): self
    {
        return self::from([
            'type' => $invoice->type,

            'title' => $invoice->title,
            'description' => $invoice->description,

            'amount' => $invoice->amount_float,
        ]);
    }
}
