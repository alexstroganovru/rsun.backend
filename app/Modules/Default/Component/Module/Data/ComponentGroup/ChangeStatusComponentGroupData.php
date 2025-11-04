<?php

declare(strict_types=1);

namespace Default\Component\Module\Data\ComponentGroup;

use Default\Component\Module\Data\AbstractData;
use Default\Component\Module\Enums\ComponentGroupStatusEnum;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="ChangeStatusComponentGroupData",
 *    required={"status"},
 *
 *    @OA\Property(property="status", ref="#/components/schemas/ComponentGroupStatusEnum"),
 *    @OA\Property(property="notes", type="string", nullable=true),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusComponentGroupData extends AbstractData
{
    public function __construct(
        #[Required, Enum(ComponentGroupStatusEnum::class)]
        public readonly ComponentGroupStatusEnum $status,

        #[Nullable, StringType]
        public readonly ?string $notes = null,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
