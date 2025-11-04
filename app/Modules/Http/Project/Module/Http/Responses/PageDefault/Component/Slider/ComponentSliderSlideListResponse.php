<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Slider;

use Default\Component\Module\Entities\Slider\ComponentSlider;
use Default\Component\Module\Entities\Slider\ComponentSliderSlide;
use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\DataCollection;

/**
 * @OA\Schema(
 *     schema="ComponentSliderSlideListResponse",
 *
 *     @OA\Property(property="data", type="array", @OA\Items(ref="#/components/schemas/ComponentSliderSlideResponse")),
 *     @OA\Property(property="count", type="int", default=0),
 * )
 *
 * @property-read DataCollection<ComponentSliderSlideResponse> $data
 */
class ComponentSliderSlideListResponse extends AbstractResponse
{
    public function __construct(
        public readonly DataCollection $data,
        public readonly int $count = 0,
    ) {}

    public static function fromEntity(ComponentSlider $componentSlider): self
    {
        return new self(
            data: ComponentSliderSlideResponse::collect(
                $componentSlider->slideList
                    ->map(static fn (ComponentSliderSlide $slide) => ComponentSliderSlideResponse::fromEntity($slide)),
                DataCollection::class
            ),
            count: $componentSlider->slideList->count()
        );
    }
}
