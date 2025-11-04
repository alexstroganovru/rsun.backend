<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Banner;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateComponentBannerData",
 *
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="link", type="string", nullable=true),
 *    @OA\Property(property="template", type="string", nullable=true),
 * )
 */
final class UpdateComponentBannerData extends CreateComponentBannerData {}
