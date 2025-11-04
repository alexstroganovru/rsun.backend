<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Data\Invoice;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateInvoiceData",
 *
 *    @OA\Property(property="type", ref="#/components/schemas/InvoiceTypeEnum"),
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="description", type="string", nullable=true),
 * )
 */
final class UpdateInvoiceData extends CreateInvoiceData {}
