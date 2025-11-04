<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\ComponentGroup\Log;

use App\Data\Contracts\LogDataContract;
use Default\Component\Module\Data\ComponentGroup\UpdateComponentGroupData;
use Default\Component\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdateComponentGroupLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateComponentGroupData"),
 * )
 */
final class UpdateComponentGroupLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateComponentGroupData $new_data,
    ) {}
}
