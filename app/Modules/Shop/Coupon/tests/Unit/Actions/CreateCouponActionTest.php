<?php

declare(strict_types=1);

use Shop\Coupon\Module\Actions\CreateCouponAction;
use Shop\Coupon\Module\Data\Coupon\CreateCouponData;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-shop', 'module-coupon');

test('successfully create new coupon', function (): void {
    $data = CreateCouponData::from(makeCouponData());

    $coupon = (new CreateCouponAction($data))->handle();

    expect($coupon->type)->toBe($data->type)
        ->and($coupon->code)->toBe($data->code)
        ->and($coupon->title)->toBe($data->title)
        ->and($coupon->annotation)->toBe($data->annotation)
        ->and($coupon->value)->toBe($data->value)
        ->and($coupon->limit)->toBe($data->limit)
        ->and($coupon->is_multi)->toBe($data->is_multi)
        ->and($coupon->start_at?->format('d-m-Y'))->toBe($data->start_at?->format('d-m-Y'))
        ->and($coupon->end_at?->format('d-m-Y'))->toBe($data->end_at?->format('d-m-Y'));
});
