<?php

declare(strict_types=1);

namespace Media\Default\Module\Data\Gallery;

use Media\Default\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="GetMediaGalleryData",
 *    required={"collection"},
 *
 *    @OA\Property(property="collection", type="string"),
 * )
 */
class GetMediaGalleryData extends AbstractData
{
    public function __construct(
        #[Required, Uuid]
        public readonly string $collection,
    ) {}
}
