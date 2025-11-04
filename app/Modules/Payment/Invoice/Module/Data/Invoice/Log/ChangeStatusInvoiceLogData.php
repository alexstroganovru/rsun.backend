<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Data\Invoice\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Data\AbstractData;
use Payment\Invoice\Module\Enums\InvoiceStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="ChangeStatusInvoiceLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/InvoiceStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/InvoiceStatusEnum"),
 * )
 */
final class ChangeStatusInvoiceLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(InvoiceStatusEnum::class)]
        public readonly InvoiceStatusEnum $old_status,
        #[Required, Enum(InvoiceStatusEnum::class)]
        public readonly InvoiceStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
