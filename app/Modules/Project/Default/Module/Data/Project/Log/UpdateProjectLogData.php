<?php

declare(strict_types=1);

namespace Project\Default\Module\Data\Project\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Project\Default\Module\Data\AbstractData;
use Project\Default\Module\Data\Project\UpdateProjectData;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdateProjectLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateProjectData"),
 * )
 */
final class UpdateProjectLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateProjectData $new_data,
    ) {}
}
