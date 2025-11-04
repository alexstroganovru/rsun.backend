<?php

declare(strict_types=1);

namespace Project\Menu\Module\Data\ProjectMenuElement;

use OpenApi\Annotations as OA;
use Project\Menu\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;
use Spatie\LaravelData\Attributes\Validation\Uuid;

/**
 * @OA\Schema(
 *    schema="CreateProjectMenuElementData",
 *    required={"title", "model_id", "model_type"},
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="model_id", type="string"),
 *    @OA\Property(property="model_type", type="string"),
 *    @OA\Property(property="parent_id", type="string", format="uuid", nullable=true),
 * )
 */
final class CreateProjectMenuElementData extends AbstractData
{
    public function __construct(
        #[Required, StringType]
        public readonly string $title,

        #[Required, Uuid]
        public readonly string $model_id,
        #[Required, StringType]
        public readonly string $model_type,

        #[Nullable, Uuid]
        public readonly ?string $parent_id = null,
    ) {}
}
