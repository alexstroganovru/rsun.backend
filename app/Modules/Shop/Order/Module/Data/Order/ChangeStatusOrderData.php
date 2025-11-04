<?php

declare(strict_types=1);

namespace Shop\Order\Module\Data\Order;

use OpenApi\Annotations as OA;
use Shop\Order\Module\Data\AbstractData;
use Shop\Order\Module\Enums\OrderStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="ChangeStatusOrderData",
 *    required={"status"},
 *
 *    @OA\Property(property="status", ref="#/components/schemas/OrderStatusEnum"),
 *    @OA\Property(property="notes", type="string", nullable=true),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusOrderData extends AbstractData
{
    public function __construct(
        #[Required, Enum(OrderStatusEnum::class)]
        public readonly OrderStatusEnum $status,

        #[Nullable, StringType]
        public readonly ?string $notes = null,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
