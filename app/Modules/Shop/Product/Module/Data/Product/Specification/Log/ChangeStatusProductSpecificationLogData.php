<?php

declare(strict_types=1);

namespace Shop\Product\Module\Data\Product\Specification\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Shop\Product\Module\Data\AbstractData;
use Shop\Product\Module\Enums\Specification\ProductSpecificationStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="ChangeStatusProductSpecificationLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/ProductSpecificationStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/ProductSpecificationStatusEnum"),
 * )
 */
final class ChangeStatusProductSpecificationLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(ProductSpecificationStatusEnum::class)]
        public readonly ProductSpecificationStatusEnum $old_status,
        #[Required, Enum(ProductSpecificationStatusEnum::class)]
        public readonly ProductSpecificationStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
