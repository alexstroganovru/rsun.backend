<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\ComponentGroup;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateComponentGroupData",
 *    required={"title"},
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="slug", type="string", nullable=true),
 * )
 */
final class UpdateComponentGroupData extends CreateComponentGroupData {}
