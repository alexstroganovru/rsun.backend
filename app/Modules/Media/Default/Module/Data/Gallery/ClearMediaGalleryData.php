<?php

declare(strict_types=1);

namespace Media\Default\Module\Data\Gallery;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="ClearMediaGalleryData",
 *    required={"collection"},
 *
 *    @OA\Property(property="collection", type="string"),
 * )
 */
class ClearMediaGalleryData extends GetMediaGalleryData {}
