<?php

declare(strict_types=1);

namespace Shop\Product\Module\Data\Product\Media\Images;

use Media\Image\Module\Data\Image\UploadImageWithoutSensitiveData;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UploadPreviewImageData",
 *
 *    @OA\Property(property="byUrl", type="string", nullable=true),
 *    @OA\Property(property="byFile", type="object", nullable=true),
 *    @OA\Property(property="byFilePath", type="string", nullable=true),
 *    @OA\Property(property="properties", ref="#/components/schemas/UploadImagePropertiesData", nullable=true),
 * )
 */
class UploadPreviewImageData extends UploadImageWithoutSensitiveData {}
