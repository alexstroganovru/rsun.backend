<?php

declare(strict_types=1);

namespace Shop\Brand\Module\Data\Brand;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateBrandData",
 *    required={"title"},
 *
 *    @OA\Property(property="title", type="string"),
 * )
 */
final class UpdateBrandData extends CreateBrandData {}
