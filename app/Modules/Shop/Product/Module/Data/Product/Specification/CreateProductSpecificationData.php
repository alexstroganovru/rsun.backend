<?php

declare(strict_types=1);

namespace Shop\Product\Module\Data\Product\Specification;

use OpenApi\Annotations as OA;
use Shop\Product\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="CreateProductSpecificationData",
 *    required={"title"},
 *
 *    @OA\Property(property="title", type="string"),
 * )
 */
class CreateProductSpecificationData extends AbstractData
{
    public function __construct(
        #[Required, StringType]
        public readonly string $title,
    ) {}
}
