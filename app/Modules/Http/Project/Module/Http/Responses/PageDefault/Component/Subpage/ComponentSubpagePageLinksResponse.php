<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\PageDefault\Component\Subpage;

use Default\Page\Module\Entities\Page;
use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="ComponentSubpagePageLinksResponse",
 *
 *    @OA\Property(property="self", type="string", nullable=true),
 * )
 */
class ComponentSubpagePageLinksResponse extends AbstractResponse
{
    public function __construct(
        public readonly ?string $self = null,
    ) {}

    public static function fromEntity(Page $page): self
    {
        return self::from([
            'self' => $page->endpoint,
        ]);
    }
}
