<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\Component;

use Default\Component\Module\Data\AbstractData;
use Default\Component\Module\Enums\ComponentStatusEnum;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="ChangeStatusComponentData",
 *    required={"status"},
 *
 *    @OA\Property(property="status", ref="#/components/schemas/ComponentStatusEnum"),
 *    @OA\Property(property="notes", type="string", nullable=true),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusComponentData extends AbstractData
{
    public function __construct(
        #[Required, Enum(ComponentStatusEnum::class)]
        public readonly ComponentStatusEnum $status,

        #[Nullable, StringType]
        public readonly ?string $notes = null,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
