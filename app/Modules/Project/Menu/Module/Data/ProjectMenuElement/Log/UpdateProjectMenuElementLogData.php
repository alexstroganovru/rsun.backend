<?php

declare(strict_types=1);

namespace Project\Menu\Module\Data\ProjectMenuElement\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Project\Menu\Module\Data\AbstractData;
use Project\Menu\Module\Data\ProjectMenuElement\UpdateProjectMenuElementData;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdateProjectLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateProjectMenuElementData"),
 * )
 */
final class UpdateProjectMenuElementLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateProjectMenuElementData $new_data,
    ) {}
}
