<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Subpage;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateComponentSubpageData",
 *
 *    @OA\Property(property="template", type="string", nullable=true),
 * )
 */
final class UpdateComponentSubpageData extends CreateComponentSubpageData {}
