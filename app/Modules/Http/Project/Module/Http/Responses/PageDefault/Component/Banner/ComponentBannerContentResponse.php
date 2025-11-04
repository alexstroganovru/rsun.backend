<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Banner;

use Http\Project\Module\Http\Responses\PageDefault\Component\AbstractPageComponentContentResponse;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="ComponentBannerContentResponse",
 *
 *    @OA\Property(property="bannerList", ref="#/components/schemas/ComponentBannerElementListResponse"),
 *    @OA\Property(property="template", type="string", nullable=true),
 * )
 */
class ComponentBannerContentResponse extends AbstractPageComponentContentResponse
{
    public function __construct(
        public readonly ComponentBannerElementListResponse $bannerList,

        public readonly ?string $template = null,
    ) {}
}
