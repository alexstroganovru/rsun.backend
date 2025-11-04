<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Component;

use Default\Component\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="UpdateComponentData",
 *
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="component_group_id", type="string", format="uuid", nullable=true),
 *    @OA\Property(property="slug", type="string", nullable=true),
 * )
 */
final class UpdateComponentData extends AbstractData
{
    public function __construct(
        #[Nullable, StringType]
        public readonly ?string $title = null,
        #[Nullable, StringType]
        public readonly ?string $annotation = null,

        #[Nullable, Uuid]
        public readonly ?string $component_group_id = null,

        #[Nullable, StringType]
        public readonly ?string $slug = null,
    ) {}
}
