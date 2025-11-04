<?php

declare(strict_types=1);

namespace Default\Company\Module\Data\Company;

use OpenApi\Annotations as OA;

/**
 * @OA\Schema(
 *    schema="UpdateCompanyData",
 *    required={"inn"},
 *
 *    @OA\Property(property="inn", type="string"),
 *    @OA\Property(property="ogrn", type="string", nullable=true),
 *    @OA\Property(property="name", type="string", nullable=true),
 *    @OA\Property(property="tax", ref="#/components/schemas/CompanyTaxTypeEnum", nullable=true),
 *    @OA\Property(property="address", type="string", nullable=true),
 * )
 */
final class UpdateCompanyData extends CreateCompanyData {}
