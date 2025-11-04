<?php

declare(strict_types=1);

namespace Project\Product\Module\Data\ProjectProduct\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Project\Product\Module\Data\AbstractData;
use Project\Product\Module\Data\ProjectProduct\UpdateProjectProductData;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdateProjectProductLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateProjectProductData"),
 * )
 */
final class UpdateProjectProductLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateProjectProductData $new_data,
    ) {}
}
