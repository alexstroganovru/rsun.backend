<?php

declare(strict_types=1);

namespace Media\Image\Module\Data\Image;

use Media\Image\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="DeleteImageListData",
 *    required={"imageIdList"},
 *
 *    @OA\Property(property="imageIdList"),
 * )
 */
final class DeleteImageListData extends AbstractData
{
    public function __construct(
        #[Required, ArrayType('string')]
        public readonly array $imageIdList,
    ) {}
}
