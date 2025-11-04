<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Subpage\Log;

use App\Data\Contracts\LogDataContract;
use Default\Component\Module\Data\AbstractData;
use Default\Component\Module\Data\Subpage\UpdateComponentSubpageData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdateComponentSubpageLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateComponentSubpageData"),
 * )
 */
final class UpdateComponentSubpageLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateComponentSubpageData $new_data,
    ) {}
}
