<?php

declare(strict_types=1);

use Shop\Discount\Module\Actions\CreateDiscountAction;
use Shop\Discount\Module\Data\Discount\CreateDiscountData;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-shop', 'module-discount');

test('successfully create new discount', function (): void {
    $data = CreateDiscountData::from(makeDiscountData());

    $discount = (new CreateDiscountAction($data))->handle();

    expect($discount->type)->toBe($data->type)
        ->and($discount->title)->toBe($data->title)
        ->and($discount->annotation)->toBe($data->annotation)
        ->and($discount->value)->toBe($data->value)
        ->and($discount->limit)->toBe($data->limit)
        ->and($discount->is_multi)->toBe($data->is_multi)
        ->and($discount->start_at?->format('d-m-Y'))->toBe($data->start_at?->format('d-m-Y'))
        ->and($discount->end_at?->format('d-m-Y'))->toBe($data->end_at?->format('d-m-Y'));
});
