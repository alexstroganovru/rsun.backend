<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Banner;

use Default\Component\Module\Data\AbstractData;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="CreateComponentBannerElementData",
 *
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="link", type="string", nullable=true),
 * )
 */
class CreateComponentBannerElementData extends AbstractData
{
    public function __construct(
        public readonly ?string $title = null,
        public readonly ?string $link = null,
    ) {}
}
