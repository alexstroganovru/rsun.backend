<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Data\Invoice\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Data\AbstractData;
use Payment\Invoice\Module\Data\InvoiceItem\UpdateInvoiceItemData;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="UpdateInvoiceItemLogData",
 *    required={"itemId", "new_data"},
 *
 *    @OA\Property(property="itemId", type="string", format="uuid"),
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateInvoiceItemData"),
 * )
 */
final class UpdateInvoiceItemLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $itemId,
        #[Required]
        public readonly UpdateInvoiceItemData $new_data,
    ) {}
}
