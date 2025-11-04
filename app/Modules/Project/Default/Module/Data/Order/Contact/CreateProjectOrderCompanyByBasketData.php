<?php

declare(strict_types=1);

namespace Project\Default\Module\Data\Order\Contact;

use Arr;
use Http\Project\Module\Http\Requests\Web\Basket\CreateOrderBasketWebRequest;
use OpenApi\Annotations as OA;
use Project\Default\Module\Data\AbstractData;
use Spatie\LaravelData\Attributes\Validation\DigitsBetween;
use Spatie\LaravelData\Attributes\Validation\Nullable;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Attributes\Validation\StringType;

/**
 * @OA\Schema(
 *    schema="CreateProjectOrderCompanyByBasketData",
 *    required={"inn"},
 *
 *    @OA\Property(property="inn", type="integer"),
 *    @OA\Property(property="ogrn", type="integer", nullable=true),
 *    @OA\Property(property="address", type="string", nullable=true),
 * )
 */
final class CreateProjectOrderCompanyByBasketData extends AbstractData
{
    public function __construct(
        #[Required, StringType, DigitsBetween(10, 11)]
        public readonly int $inn,
        #[Nullable, StringType, DigitsBetween(13, 15)]
        public readonly ?int $ogrn = null,
        #[Nullable, StringType]
        public readonly ?string $address = null,
    ) {}

    public static function fromRequest(CreateOrderBasketWebRequest $request): self
    {
        $company = $request->get('company');

        return self::from([
            'inn' => (int) Arr::get($company, 'inn'), // $request->integer('company.inn'),
            'ogrn' => Arr::has($company, 'ogrn') ? (int) Arr::get($company, 'ogrn') : null,
            // $request->has('company.ogrn') ? $request->integer('company.ogrn') : null,
            'address' => Arr::get($company, 'address'), // $request->get('company.address'),
        ]);
    }
}
