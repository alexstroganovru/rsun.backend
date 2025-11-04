<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Slider;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateComponentSliderSlideData",
 *
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="text", type="string", nullable=true),
 *    @OA\Property(property="link", type="string", nullable=true),
 * )
 */
final class UpdateComponentSliderSlideData extends CreateComponentSliderSlideData {}
