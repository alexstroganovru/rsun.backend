<?php

declare(strict_types=1);

namespace Shop\Product\Module\Data\Product\Flag\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Shop\Product\Module\Data\AbstractData;
use Shop\Product\Module\Data\Product\Flag\UpdateFlagProductData;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdateProductFlagLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateFlagProductData"),
 * )
 */
final class UpdateProductFlagLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateFlagProductData $new_data,
    ) {}
}
