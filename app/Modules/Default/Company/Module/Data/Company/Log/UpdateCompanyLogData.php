<?php

declare(strict_types=1);

namespace Default\Company\Module\Data\Company\Log;

use App\Data\Contracts\LogDataContract;
use Default\Company\Module\Data\Company\UpdateCompanyData;
use Default\Company\Module\Data\AbstractData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdateCompanyLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/UpdateCompanyData"),
 * )
 */
final class UpdateCompanyLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly UpdateCompanyData $new_data,
    ) {}
}
