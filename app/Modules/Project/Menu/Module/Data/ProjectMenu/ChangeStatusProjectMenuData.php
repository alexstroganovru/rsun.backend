<?php

declare(strict_types=1);

namespace Project\Menu\Module\Data\ProjectMenu;

use OpenApi\Annotations as OA;
use Project\Menu\Module\Data\AbstractData;
use Project\Menu\Module\Enums\ProjectMenuStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="ChangeStatusProjectMenuData",
 *    required={"status"},
 *
 *    @OA\Property(property="status", ref="#/components/schemas/ProjectMenuStatusEnum"),
 *    @OA\Property(property="notes", type="string", nullable=true),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusProjectMenuData extends AbstractData
{
    public function __construct(
        #[Required, Enum(ProjectMenuStatusEnum::class)]
        public readonly ProjectMenuStatusEnum $status,

        #[Nullable, StringType]
        public readonly ?string $notes = null,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
