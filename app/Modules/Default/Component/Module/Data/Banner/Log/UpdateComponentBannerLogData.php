<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Banner\Log;

use App\Data\Contracts\LogDataContract;
use Default\Component\Module\Data\Banner\UpdateComponentBannerData;
use Default\Component\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdateComponentBannerLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateComponentBannerData"),
 * )
 */
final class UpdateComponentBannerLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateComponentBannerData $new_data,
    ) {}
}
