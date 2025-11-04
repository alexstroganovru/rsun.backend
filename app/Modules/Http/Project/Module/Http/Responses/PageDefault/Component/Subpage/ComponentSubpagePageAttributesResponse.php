<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Subpage;

use Default\Page\Module\Entities\Page;
use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="ComponentSubpagePageAttributesResponse",
 *
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 * )
 */
class ComponentSubpagePageAttributesResponse extends AbstractResponse
{
    public function __construct(
        public readonly ?string $title = null,
        public readonly ?string $annotation = null,
    ) {}

    public static function fromEntity(Page $page): self
    {
        return self::from([
            'title' => $page->title,
            'annotation' => $page->annotation,
        ]);
    }
}
