<?php

declare(strict_types=1);

namespace Media\Image\Module\Data\Gallery;

use Media\Default\Module\Data\Gallery\GetMediaGalleryData;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="GetImageGalleryData",
 *    required={"collection"},
 *
 *    @OA\Property(property="collection", type="string"),
 * )
 */
class GetImageGalleryData extends GetMediaGalleryData {}
