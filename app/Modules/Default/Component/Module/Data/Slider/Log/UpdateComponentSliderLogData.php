<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Slider\Log;

use App\Data\Contracts\LogDataContract;
use Default\Component\Module\Data\AbstractData;
use Default\Component\Module\Data\Slider\UpdateComponentSliderData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdateComponentSliderLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateComponentSliderData"),
 * )
 */
final class UpdateComponentSliderLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateComponentSliderData $new_data,
    ) {}
}
