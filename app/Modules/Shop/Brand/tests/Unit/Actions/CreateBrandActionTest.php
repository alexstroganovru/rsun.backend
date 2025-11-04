<?php

declare(strict_types=1);

use Shop\Brand\Module\Actions\CreateBrandAction;
use Shop\Brand\Module\Data\Brand\CreateBrandData;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-default', 'module-brand');

test('successfully create new brand', function (): void {
    $data = CreateBrandData::from(makeBrandData());

    $brand = (new CreateBrandAction($data))->handle();

    expect($brand->title)->toBe($data->title);
});
