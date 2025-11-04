<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\ComponentGroup;

use Default\Component\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="CreateComponentGroupData",
 *    required={"title"},
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="slug", type="string", nullable=true),
 * )
 */
class CreateComponentGroupData extends AbstractData
{
    public function __construct(
        #[Required, StringType]
        public readonly string $title,

        #[Nullable, StringType]
        public readonly ?string $annotation = null,

        #[Nullable, StringType]
        public readonly ?string $slug = null,
    ) {}
}
