<?php

declare(strict_types=1);

namespace Shop\Product\Module\Data\Product\Flag;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateFlagProductData",
 *    required={"title", "bg_color", "color"},
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="bg_color", type="string"),
 *    @OA\Property(property="color", type="string"),
 *    @OA\Property(property="slug", type="string", nullable=true),
 * )
 */
final class UpdateFlagProductData extends CreateFlagProductData {}
