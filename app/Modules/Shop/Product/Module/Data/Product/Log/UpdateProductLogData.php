<?php

declare(strict_types=1);

namespace Shop\Product\Module\Data\Product\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Shop\Product\Module\Data\AbstractData;
use Shop\Product\Module\Data\Product\UpdateProductData;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdateProductLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateProductData"),
 * )
 */
final class UpdateProductLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateProductData $new_data,
    ) {}
}
