<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Data\Invoice\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Data\AbstractData;
use Payment\Invoice\Module\Data\Invoice\UpdateInvoiceData;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdateInvoiceLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateInvoiceData"),
 * )
 */
final class UpdateInvoiceLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateInvoiceData $new_data,
    ) {}
}
