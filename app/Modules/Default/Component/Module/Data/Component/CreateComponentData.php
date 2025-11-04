<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Component;

use Default\Component\Module\Data\AbstractData;
use Default\Component\Module\Enums\ComponentTypeEnum;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="CreateComponentData",
 *    required={"type"},
 *
 *    @OA\Property(property="type", ref="#/components/schemas/ComponentTypeEnum"),
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="component_group_id", type="string", format="uuid", nullable=true),
 *    @OA\Property(property="slug", type="string", nullable=true),
 * )
 */
final class CreateComponentData extends AbstractData
{
    public function __construct(
        #[Nullable, Enum(ComponentTypeEnum::class)]
        public readonly ComponentTypeEnum $type,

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
