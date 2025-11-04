<?php

declare(strict_types=1);

namespace Project\Default\Module\Data\Project;

use OpenApi\Annotations as OA;
use Project\Default\Module\Data\AbstractData;
use Project\Default\Module\Enums\ProjectStatusEnum;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="ChangeStatusProjectData",
 *    required={"status"},
 *
 *    @OA\Property(property="status", ref="#/components/schemas/ProjectStatusEnum"),
 *    @OA\Property(property="notes", type="string", nullable=true),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusProjectData extends AbstractData
{
    public function __construct(
        #[Required, Enum(ProjectStatusEnum::class)]
        public readonly ProjectStatusEnum $status,

        #[Nullable, StringType]
        public readonly ?string $notes = null,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
