<?php

declare(strict_types=1);

namespace Media\Image\Module\Data\Gallery;

use Media\Default\Module\Data\Gallery\UploadMediaGalleryWithoutSensitiveData;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UploadImageGalleryWithoutSensitiveData",
 *
 *    @OA\Property(property="byUrls", type="array", @OA\Items(type="string"), nullable=true),
 *    @OA\Property(property="byFiles", type="array", @OA\Items(type="object"), nullable=true),
 *    @OA\Property(property="byFolder", type="string", nullable=true),
 * )
 */
class UploadImageGalleryWithoutSensitiveData extends UploadMediaGalleryWithoutSensitiveData {}
