<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Multi;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateComponentMultiData",
 *
 *    @OA\Property(property="template", type="string", nullable=true),
 * )
 */
final class UpdateComponentMultiData extends CreateComponentMultiData {}
