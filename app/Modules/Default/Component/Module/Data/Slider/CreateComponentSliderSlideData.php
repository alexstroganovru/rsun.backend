<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Slider;

use Default\Component\Module\Data\AbstractData;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="CreateComponentSliderSlideData",
 *
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="text", type="string", nullable=true),
 *    @OA\Property(property="link", type="string", nullable=true),
 * )
 */
class CreateComponentSliderSlideData extends AbstractData
{
    public function __construct(
        public readonly ?string $title = null,
        public readonly ?string $text = null,
        public readonly ?string $link = null,
    ) {}
}
