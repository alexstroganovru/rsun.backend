<?php

declare(strict_types=1);

namespace Media\Image\Module\Data\Gallery;

use Media\Default\Module\Data\Gallery\ClearMediaGalleryData;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="ClearImageGalleryData",
 *    required={"collection"},
 *
 *    @OA\Property(property="collection", type="string"),
 * )
 */
final class ClearImageGalleryData extends ClearMediaGalleryData {}
