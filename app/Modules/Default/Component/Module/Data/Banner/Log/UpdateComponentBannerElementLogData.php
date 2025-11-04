<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Banner\Log;

use App\Data\Contracts\LogDataContract;
use Default\Component\Module\Data\Banner\UpdateComponentBannerElementData;
use Default\Component\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdateComponentBannerElementLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateComponentBannerElementData"),
 * )
 */
final class UpdateComponentBannerElementLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateComponentBannerElementData $new_data,
    ) {}
}
