<?php

declare(strict_types=1);

namespace Default\Company\Module\Data\Company\Log;

use App\Data\Contracts\LogDataContract;
use Default\Company\Module\Data\AbstractData;
use Default\Company\Module\Enums\CompanyStatusEnum;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\ArrayType;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="ChangeStatusCompanyLogData",
 *    required={"old_status", "new_status"},
 *
 *    @OA\Property(property="old_status", ref="#/components/schemas/CompanyStatusEnum"),
 *    @OA\Property(property="new_status", ref="#/components/schemas/CompanyStatusEnum"),
 * )
 */
final class ChangeStatusCompanyLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required, Enum(CompanyStatusEnum::class)]
        public readonly CompanyStatusEnum $old_status,
        #[Required, Enum(CompanyStatusEnum::class)]
        public readonly CompanyStatusEnum $new_status,
        #[ArrayType]
        public readonly array $data = [],
    ) {}
}
