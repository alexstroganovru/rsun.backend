<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Slider;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateComponentSliderData",
 *
 *    @OA\Property(property="template", type="string", nullable=true),
 * )
 */
final class UpdateComponentSliderData extends CreateComponentSliderData {}
