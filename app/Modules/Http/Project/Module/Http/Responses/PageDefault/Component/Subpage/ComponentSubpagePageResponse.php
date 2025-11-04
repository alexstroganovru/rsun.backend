<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Subpage;

use Default\Page\Module\Entities\Page;
use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="ComponentSubpagePageResponse",
 *
 *    @OA\Property(property="type", type="string"),
 *    @OA\Property(property="id", type="string", format="uuid"),
 *    @OA\Property(property="attributes", ref="#/components/schemas/ComponentSubpagePageAttributesResponse"),
 *    @OA\Property(property="links", ref="#/components/schemas/ComponentSubpagePageLinksResponse"),
 * )
 */
class ComponentSubpagePageResponse extends AbstractResponse
{
    public function __construct(
        public readonly string $id,
        public readonly string $type,
        public readonly ComponentSubpagePageAttributesResponse $attributes,
        public readonly ComponentSubpagePageLinksResponse $links,
    ) {}

    public static function fromEntity(Page $page): self
    {
        return self::from([
            'id' => $page->getKey(),
            'type' => $page->getMorphClass(),
            'attributes' => ComponentSubpagePageAttributesResponse::fromEntity($page),
            'links' => ComponentSubpagePageLinksResponse::fromEntity($page),
        ]);
    }
}
