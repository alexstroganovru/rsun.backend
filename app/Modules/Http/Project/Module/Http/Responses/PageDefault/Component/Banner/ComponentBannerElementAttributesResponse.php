<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Banner;

use Default\Component\Module\Entities\Banner\ComponentBannerElement;
use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="ComponentBannerElementAttributesResponse",
 *
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="link", type="string", nullable=true),
 * )
 */
class ComponentBannerElementAttributesResponse extends AbstractResponse
{
    public function __construct(
        public readonly ?string $title = null,
        public readonly ?string $link = null,
    ) {}

    public static function fromEntity(ComponentBannerElement $banner): self
    {
        return self::from([
            'title' => $banner->title,
            'link' => $banner->link,
        ]);
    }
}
