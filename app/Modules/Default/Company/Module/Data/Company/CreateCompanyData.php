<?php

declare(strict_types=1);

namespace Default\Company\Module\Data\Company;

use Default\Company\Module\Data\AbstractData;
use Default\Company\Module\Enums\CompanyTaxTypeEnum;
use OpenApi\Annotations as OA;
use Spatie\LaravelData\Attributes\Validation\DigitsBetween;
use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="CreateCompanyData",
 *    required={"inn"},
 *
 *    @OA\Property(property="inn", type="string"),
 *    @OA\Property(property="ogrn", type="string", nullable=true),
 *    @OA\Property(property="name", type="string", nullable=true),
 *    @OA\Property(property="tax", ref="#/components/schemas/CompanyTaxTypeEnum", nullable=true),
 *    @OA\Property(property="address", type="string", nullable=true),
 * )
 */
class CreateCompanyData extends AbstractData
{
    public function __construct(
        #[Required, StringType, DigitsBetween(10, 11)]
        public readonly string $inn,
        #[Nullable, StringType, DigitsBetween(13, 15)]
        public readonly ?string $ogrn = null,
        #[Nullable, StringType]
        public readonly ?string $name = null,
        #[Nullable, Enum(CompanyTaxTypeEnum::class)]
        public readonly ?CompanyTaxTypeEnum $tax = null,
        #[Nullable, StringType]
        public readonly ?string $address = null,
    ) {}
}
