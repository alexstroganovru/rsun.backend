<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Subpage;

use Http\Project\Module\Http\Responses\PageDefault\Component\AbstractPageComponentContentResponse;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="ComponentSubpageContentResponse",
 *
 *    @OA\Property(property="pageList", ref="#/components/schemas/ComponentSubpagePageListResponse"),
 *    @OA\Property(property="template", type="string", nullable=true),
 * )
 */
class ComponentSubpageContentResponse extends AbstractPageComponentContentResponse
{
    public function __construct(
        public readonly ComponentSubpagePageListResponse $pageList,

        public readonly ?string $template = null,
    ) {}
}
