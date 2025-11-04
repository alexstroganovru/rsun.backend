<?php

declare(strict_types=1);

namespace Media\Default\Module\Data\Media;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="DeleteMediaData",
 *
 *    @OA\Property(property="imageId", type="string", nullable=true),
 *    @OA\Property(property="collection", type="string", nullable=true),
 * )
 */
final class DeleteMediaData extends GetMediaData {}
