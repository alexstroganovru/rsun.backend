<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Text;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateComponentTextData",
 *
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="text", type="string", nullable=true),
 *    @OA\Property(property="template", type="string", nullable=true),
 * )
 */
final class UpdateComponentTextData extends CreateComponentTextData {}
