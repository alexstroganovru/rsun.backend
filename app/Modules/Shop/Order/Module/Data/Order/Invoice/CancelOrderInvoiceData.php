<?php

declare(strict_types=1);

namespace Shop\Order\Module\Data\Order\Invoice;

use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Entities\Invoice;
use Shop\Order\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="CancelOrderInvoiceData",
 *
 *    @OA\Property(property="invoiceId", type="string", format="uuid"),
 * )
 */
final class CancelOrderInvoiceData extends AbstractData
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $invoiceId,
    ) {}

    public static function fromEntity(Invoice $invoice): self
    {
        return self::from([
            'invoiceId' => $invoice->getKey(),
        ]);
    }
}
