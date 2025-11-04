<?php

declare(strict_types=1);

namespace Media\Image\Module\Data\Image;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="DeleteImageData",
 *
 *    @OA\Property(property="imageId", type="string", nullable=true),
 *    @OA\Property(property="collection", type="string", nullable=true),
 * )
 */
final class DeleteImageData extends GetImageData {}
