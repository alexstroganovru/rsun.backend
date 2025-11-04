<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Multi;

use Http\Project\Module\Http\Responses\PageDefault\Component\AbstractPageComponentContentResponse;
use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentListResponse;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="ComponentMultiContentResponse",
 *
 *    @OA\Property(property="componentList", ref="#/components/schemas/PageComponentListResponse"),
 *    @OA\Property(property="template", type="string", nullable=true),
 * )
 */
class ComponentMultiContentResponse extends AbstractPageComponentContentResponse
{
    public function __construct(
        public readonly PageComponentListResponse $componentList,

        public readonly ?string $template = null,
    ) {}
}
