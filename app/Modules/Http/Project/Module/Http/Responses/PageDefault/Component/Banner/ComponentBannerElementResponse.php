<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Banner;

use Default\Component\Module\Entities\Banner\ComponentBannerElement;
use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="ComponentBannerElementResponse",
 *
 *    @OA\Property(property="type", type="string", default="banner"),
 *    @OA\Property(property="id", type="string", format="uuid"),
 *    @OA\Property(property="attributes", ref="#/components/schemas/ComponentBannerElementAttributesResponse"),
 * )
 */
class ComponentBannerElementResponse extends AbstractResponse
{
    public function __construct(
        public readonly string $id,
        public readonly string $type,
        public readonly ComponentBannerElementAttributesResponse $attributes,
    ) {}

    public static function fromEntity(ComponentBannerElement $banner): self
    {
        return self::from([
            'id' => $banner->getKey(),
            'type' => 'banner',
            'attributes' => ComponentBannerElementAttributesResponse::fromEntity($banner),
        ]);
    }
}
