<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Slider\Log;

use App\Data\Contracts\LogDataContract;
use Default\Component\Module\Data\AbstractData;
use Default\Component\Module\Enums\Slider\ComponentSliderSlideStatusEnum;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="ChangeStatusComponentSliderSlideLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/ComponentSliderSlideStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/ComponentSliderSlideStatusEnum"),
 * )
 */
final class ChangeStatusComponentSliderSlideLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(ComponentSliderSlideStatusEnum::class)]
        public readonly ComponentSliderSlideStatusEnum $old_status,
        #[Required, Enum(ComponentSliderSlideStatusEnum::class)]
        public readonly ComponentSliderSlideStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
