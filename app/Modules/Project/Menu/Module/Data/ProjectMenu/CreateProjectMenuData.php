<?php

declare(strict_types=1);

namespace Project\Menu\Module\Data\ProjectMenu;

use OpenApi\Annotations as OA;
use Project\Menu\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="CreateProjectMenuData",
 *    required={"title"},
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="annotation", type="string", nullable=true),
 *    @OA\Property(property="slug", type="string", nullable=true),
 * )
 */
class CreateProjectMenuData extends AbstractData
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
