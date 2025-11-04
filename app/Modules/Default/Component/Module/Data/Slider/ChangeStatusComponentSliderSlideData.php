<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Slider;

use Default\Component\Module\Data\AbstractData;
use Default\Component\Module\Enums\Slider\ComponentSliderSlideStatusEnum;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="ChangeStatusComponentSliderSlideData",
 *    required={"status"},
 *
 *    @OA\Property(property="status", ref="#/components/schemas/ComponentSliderSlideStatusEnum"),
 *    @OA\Property(property="notes", type="string", nullable=true),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusComponentSliderSlideData extends AbstractData
{
    public function __construct(
        #[Required, Enum(ComponentSliderSlideStatusEnum::class)]
        public readonly ComponentSliderSlideStatusEnum $status,

        #[Nullable, StringType]
        public readonly ?string $notes = null,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
