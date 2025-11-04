<?php

declare(strict_types=1);

namespace Default\Url\Module\Data;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateUrlData",
 *    required={"slug"},
 *
 *    @OA\Property(property="slug", type="string"),
 *    @OA\Property(property="parent_id", type="string", format="uuid", nullable=true),
 *    @OA\Property(property="parent_type", type="string", nullable=true),
 *    @OA\Property(property="path", type="string", nullable=true),
 *    @OA\Property(property="regenerateSlug", type="boolean", default=true),
 * )
 */
final class UpdateUrlData extends CreateUrlData {}
