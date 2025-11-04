<?php

declare(strict_types=1);

namespace Shop\Product\Module\Data\Product\Specification;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateProductSpecificationData",
 *    required={"title"},
 *
 *    @OA\Property(property="title", type="string"),
 * )
 */
final class UpdateProductSpecificationData extends CreateProductSpecificationData {}
