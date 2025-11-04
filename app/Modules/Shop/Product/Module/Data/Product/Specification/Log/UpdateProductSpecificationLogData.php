<?php

declare(strict_types=1);

namespace Shop\Product\Module\Data\Product\Specification\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Shop\Product\Module\Data\AbstractData;
use Shop\Product\Module\Data\Product\Specification\UpdateProductSpecificationData;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdateProductSpecificationLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateProductSpecificationData"),
 * )
 */
final class UpdateProductSpecificationLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateProductSpecificationData $new_data,
    ) {}
}
