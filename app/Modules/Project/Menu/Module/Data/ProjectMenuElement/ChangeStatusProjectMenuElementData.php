<?php

declare(strict_types=1);

namespace Project\Menu\Module\Data\ProjectMenuElement;

use OpenApi\Annotations as OA;
use Project\Menu\Module\Data\AbstractData;
use Project\Menu\Module\Enums\ProjectMenuElementStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="ChangeStatusProjectMenuElementData",
 *    required={"status"},
 *
 *    @OA\Property(property="status", ref="#/components/schemas/ProjectMenuElementStatusEnum"),
 *    @OA\Property(property="notes", type="string", nullable=true),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusProjectMenuElementData extends AbstractData
{
    public function __construct(
        #[Required, Enum(ProjectMenuElementStatusEnum::class)]
        public readonly ProjectMenuElementStatusEnum $status,

        #[Nullable, StringType]
        public readonly ?string $notes = null,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
