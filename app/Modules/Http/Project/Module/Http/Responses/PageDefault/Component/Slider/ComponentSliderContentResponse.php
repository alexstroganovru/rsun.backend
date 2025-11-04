<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Slider;

use Http\Project\Module\Http\Responses\PageDefault\Component\AbstractPageComponentContentResponse;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="ComponentSliderContentResponse",
 *
 *    @OA\Property(property="slideList", ref="#/components/schemas/ComponentSliderSlideListResponse"),
 *    @OA\Property(property="template", type="string", nullable=true),
 * )
 */
class ComponentSliderContentResponse extends AbstractPageComponentContentResponse
{
    public function __construct(
        public readonly ComponentSliderSlideListResponse $slideList,

        public readonly ?string $template = null,
    ) {}
}
