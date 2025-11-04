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
 *    schema="UpdateProjectMenuElementData",
 *    required={"title"},
 *
 *    @OA\Property(property="title", type="string"),
 *    @OA\Property(property="parent_id", type="string", format="uuid", nullable=true),
 * )
 */
final class UpdateProjectMenuElementData extends AbstractData
{
    public function __construct(
        #[Required, StringType]
        public readonly string $title,

        #[Nullable, Uuid]
        public readonly ?string $parent_id = null,
    ) {}
}
