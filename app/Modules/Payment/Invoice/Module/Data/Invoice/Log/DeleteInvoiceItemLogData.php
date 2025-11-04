<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Data\Invoice\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="DeleteInvoiceItemLogData",
 *    required={"itemId"},
 *
 *    @OA\Property(property="itemId", type="string", format="uuid"),
 * )
 */
final class DeleteInvoiceItemLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $itemId,
    ) {}
}
