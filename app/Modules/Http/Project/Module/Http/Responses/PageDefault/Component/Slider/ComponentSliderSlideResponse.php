<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Slider;

use Default\Component\Module\Dictionaries\ComponentSliderSlideDictionary;
use Default\Component\Module\Entities\Slider\ComponentSliderSlide;
use Default\Component\Module\Enums\Slider\ComponentSliderSlideStatusEnum;
use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="ComponentSliderSlideResponse",
 *
 *    @OA\Property(property="status", ref="#/components/schemas/ComponentSliderSlideStatusEnum"),
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="text", type="string", nullable=true),
 *    @OA\Property(property="link", type="string", nullable=true),
 * )
 */
class ComponentSliderSlideResponse extends AbstractResponse
{
    public function __construct(
        public readonly ComponentSliderSlideStatusEnum $status = ComponentSliderSlideStatusEnum::ONLINE,

        public readonly ?string $title = null,
        public readonly ?string $text = null,

        public readonly ?string $link = null,
    ) {}

    public static function fromEntity(ComponentSliderSlide $componentSliderSlide): self
    {
        return self::from([
            'status' => $componentSliderSlide->{ComponentSliderSlideDictionary::FIELD_STATUS},

            'title' => $componentSliderSlide->title,
            'text' => $componentSliderSlide->text,

            'link' => $componentSliderSlide->link,
        ]);
    }
}
