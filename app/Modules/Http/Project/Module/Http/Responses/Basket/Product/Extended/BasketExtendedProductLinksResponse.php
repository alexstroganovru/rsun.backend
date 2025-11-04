<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Responses\Basket\Product\Extended;

use Http\Project\Module\Http\Responses\AbstractResponse;
use OpenApi\Annotations as OA;
use Project\Product\Module\Entities\ProjectProduct;

/**
 * @OA\Schema(
 *    schema="BasketExtendedProductLinksResponse",
 *
 *    @OA\Property(property="self", type="string"),
 * )
 */
class BasketExtendedProductLinksResponse extends AbstractResponse
{
    public function __construct(
        public readonly ?string $self = null,
    ) {}

    public static function fromEntity(ProjectProduct $projectProduct): self
    {
        return self::from([
            'self' => $projectProduct->endpoint,
        ]);
    }
}
