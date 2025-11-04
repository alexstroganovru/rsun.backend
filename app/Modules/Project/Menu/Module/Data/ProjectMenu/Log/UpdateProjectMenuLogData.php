<?php

declare(strict_types=1);

namespace Project\Menu\Module\Data\ProjectMenu\Log;

use App\Data\Contracts\LogDataContract;
use OpenApi\Annotations as OA;
use Project\Menu\Module\Data\AbstractData;
use Project\Menu\Module\Data\ProjectMenu\UpdateProjectMenuData;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdateProjectLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateProjectMenuData"),
 * )
 */
final class UpdateProjectMenuLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateProjectMenuData $new_data,
    ) {}
}
