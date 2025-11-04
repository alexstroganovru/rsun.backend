<?php

declare(strict_types=1);

namespace Default\Seo\Module\Data\Log;

use App\Data\Contracts\LogDataContract;
use Default\Seo\Module\Data\AbstractData;
use Default\Seo\Module\Data\SeoData;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\Required;

/**
 * @OA\Schema(
 *    schema="UpdateSeoLogData",
 *    required={"new_data"},
 *
 *    @OA\Property(property="new_data", ref="#/components/schemas/SeoData"),
 * )
 */
final class UpdateSeoLogData extends AbstractData implements LogDataContract
{
    public function __construct(
        #[Required]
        public readonly SeoData $new_data,
    ) {}
}
