<?php

declare(strict_types=1);

namespace Media\Default\Module\Data\Media;

use Media\Default\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="DeleteMediaListData",
 *    required={"mediaIdList"},
 *
 *    @OA\Property(property="mediaIdList"),
 * )
 */
final class DeleteMediaListData extends AbstractData
{
    public function __construct(
        #[Required, ArrayType('string')]
        public readonly array $mediaIdList,
    ) {}
}
