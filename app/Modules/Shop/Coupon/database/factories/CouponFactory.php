<?php

declare(strict_types=1);

namespace Shop\Coupon\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use Shop\Coupon\Module\Dictionaries\CouponDictionary;
use Shop\Coupon\Module\Entities\Coupon;
use Shop\Coupon\Module\Enums\CouponTypeEnum;

final class CouponFactory extends Factory
{
    protected $model = Coupon::class;

    public function definition(): array
    {
        $type = $this->faker->randomElement(CouponTypeEnum::cases());

        return [
            CouponDictionary::FIELD_TYPE => $type,

            CouponDictionary::FIELD_CODE => now()->format('dmY_His_').str(Str::random(random_int(16, 32)))->slug()->toString(),

            CouponDictionary::FIELD_TITLE => $this->faker->sentence(3),
            CouponDictionary::FIELD_ANNOTATION => $this->faker->sentence(8),

            CouponDictionary::FIELD_VALUE => $this->value($type),

            CouponDictionary::FIELD_IS_MULTI => (bool) random_int(0, 1),
        ];
    }

    private function value(CouponTypeEnum $type): int
    {
        if ($type === CouponTypeEnum::PERCENTAGE) {
            return random_int(0, 50);
        }

        if ($type === CouponTypeEnum::FIXED_AMOUNT) {
            return random_int(100, 1000);
        }

        return random_int(1, 500);
    }
}
