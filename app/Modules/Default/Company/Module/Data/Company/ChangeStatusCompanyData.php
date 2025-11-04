<?php

declare(strict_types=1);

namespace Default\Company\Module\Data\Company;

use Default\Company\Module\Data\AbstractData;
use Default\Company\Module\Enums\CompanyStatusEnum;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="ChangeStatusCompanyData",
 *    required={"status"},
 *
 *    @OA\Property(property="status", ref="#/components/schemas/CompanyStatusEnum"),
 *    @OA\Property(property="notes", type="string", nullable=true),
 *    @OA\Property(property="data", type="array"),
 * )
 */
final class ChangeStatusCompanyData extends AbstractData
{
    public function __construct(
        #[Required, Enum(CompanyStatusEnum::class)]
        public readonly CompanyStatusEnum $status,

        #[Nullable, StringType]
        public readonly ?string $notes = null,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
