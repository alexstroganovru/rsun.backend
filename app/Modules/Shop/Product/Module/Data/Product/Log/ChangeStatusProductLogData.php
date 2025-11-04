<?php

declare(strict_types=1);

namespace Shop\Product\Module\Data\Product\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Shop\Product\Module\Data\AbstractData;
use Shop\Product\Module\Enums\ProductStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="ChangeStatusProductLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/ProductStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/ProductStatusEnum"),
 * )
 */
final class ChangeStatusProductLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(ProductStatusEnum::class)]
        public readonly ProductStatusEnum $old_status,
        #[Required, Enum(ProductStatusEnum::class)]
        public readonly ProductStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
