<?php

declare(strict_types=1);

namespace Default\Url\Module\Data;

use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\BooleanType;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="CreateUrlData",
 *    required={"slug"},
 *
 *    @OA\Property(property="slug", type="string"),
 *    @OA\Property(property="parent_id", type="string", format="uuid", nullable=true),
 *    @OA\Property(property="parent_type", type="string", nullable=true),
 *    @OA\Property(property="path", type="string", nullable=true),
 *    @OA\Property(property="regenerateSlug", type="boolean", default=true),
 * )
 */
class CreateUrlData extends AbstractData
{
    public function __construct(
        #[Required, StringType]
        public readonly string $slug,

        #[Nullable, Uuid]
        public readonly ?string $parent_id = null,
        #[Nullable, StringType]
        public readonly ?string $parent_type = null,

        #[Nullable, StringType]
        public readonly ?string $path = null,

        #[BooleanType]
        public readonly bool $regenerateSlug = true,
    ) {}
}
