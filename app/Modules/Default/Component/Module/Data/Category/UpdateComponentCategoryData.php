<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Category;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateComponentCategoryData",
 *    required={"category_id"},
 *
 *    @OA\Property(property="category_id", type="string", format="uuid"),
 *    @OA\Property(property="template", type="string", nullable=true),
 * )
 */
final class UpdateComponentCategoryData extends CreateComponentCategoryData {}
