<?php

declare(strict_types=1);

namespace Shop\Product\Module\Data\Product\Media\Images;

use Media\Image\Module\Data\Gallery\UploadImageGalleryWithoutSensitiveData;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UploadDefaultImageGalleryData",
 *
 *    @OA\Property(property="byUrls", type="array", @OA\Items(type="string"), nullable=true),
 *    @OA\Property(property="byFiles", type="array", @OA\Items(type="object"), nullable=true),
 *    @OA\Property(property="byFolder", type="string", nullable=true),
 * )
 */
class UploadDefaultImageGalleryData extends UploadImageGalleryWithoutSensitiveData {}
