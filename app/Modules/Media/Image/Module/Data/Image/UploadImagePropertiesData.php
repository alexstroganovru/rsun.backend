<?php

declare(strict_types=1);

namespace Media\Image\Module\Data\Image;

use Media\Default\Module\Data\Media\UploadMediaPropertiesData;
use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UploadImagePropertiesData",
 *
 *    @OA\Property(property="name", type="string", nullable=true),
 *    @OA\Property(property="fileName", type="string", nullable=true),
 * )
 */
final class UploadImagePropertiesData extends UploadMediaPropertiesData {}
