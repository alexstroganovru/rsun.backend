<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Data\Invoice;

use OpenApi\Annotations as OA;
use Payment\Invoice\Module\Data\AbstractData;
use Payment\Invoice\Module\Enums\InvoiceStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="ChangeStatusInvoiceData",
 *    required={"status"},
 *
 *    @OA\Property(property="status", ref="#/components/schemas/InvoiceStatusEnum"),
 *    @OA\Property(property="notes", type="string", nullable=true),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusInvoiceData extends AbstractData
{
    public function __construct(
        #[Required, Enum(InvoiceStatusEnum::class)]
        public readonly InvoiceStatusEnum $status,

        #[Nullable, StringType]
        public readonly ?string $notes = null,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
