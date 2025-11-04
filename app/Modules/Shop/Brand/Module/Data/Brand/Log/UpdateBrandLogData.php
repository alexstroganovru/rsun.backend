<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Data\Brand\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Shop\Brand\Module\Data\Brand\UpdateBrandData;
use Shop\Brand\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdateBrandLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateBrandData"),
 * )
 */
final class UpdateBrandLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateBrandData $new_data,
    ) {}
}
