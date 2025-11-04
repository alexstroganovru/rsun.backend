<?php

declare(strict_types=1);

namespace Default\Page\Module\Data\PageComponent;

use Default\Component\Module\Enums\ComponentTypeEnum;
use Default\Page\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\BooleanType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="CreatePageComponentData",
 *    required={"type"},
 *
 *    @OA\Property(property="type", ref="#/components/schemas/ComponentTypeEnum"),
 *    @OA\Property(property="title", type="string", nullable=true),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="static", type="boolean", default=false),
 *    @OA\Property(property="protected", type="boolean", default=false),
 *    @OA\Property(property="mirror_id", type="string", format="uuid", nullable=true),
 *    @OA\Property(property="parent_id", type="string", format="uuid", nullable=true),
 * )
 */
final class CreatePageComponentData extends AbstractData
{
    public function __construct(
        #[Required, Enum(ComponentTypeEnum::class)]
        public readonly ComponentTypeEnum $type,

        #[Nullable, StringType]
        public readonly ?string $title = null,
        #[Nullable, StringType]
        public readonly ?string $annotation = null,

        #[BooleanType]
        public readonly ?bool $static = false,
        #[BooleanType]
        public readonly ?bool $protected = false,

        #[Nullable, Uuid]
        public readonly ?string $mirror_id = null,

        #[Nullable, Uuid]
        public readonly ?string $parent_id = null,
    ) {}
}
