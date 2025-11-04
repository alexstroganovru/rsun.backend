<?php

declare(strict_types=1);

use Default\Page\Module\Actions\PageComponent\CreatePageComponentAction;
use Default\Page\Module\Data\PageComponent\CreatePageComponentData;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-default', 'module-page');

test('successfully created new page component', function (): void {
    $page = createPage();
    $data = CreatePageComponentData::from(makePageComponentData());

    $pageComponent = (new CreatePageComponentAction($page, $data))->handle();

    expect($pageComponent->type)->toBe($data->type)
        ->and($pageComponent->title)->toBe($data->title)
        ->and($pageComponent->annotation)->toBe($data->annotation)
        ->and($pageComponent->static)->toBe($data->static)
        ->and($pageComponent->protected)->toBe($data->protected);
});

// TODO: добавить тест на добавление зеркального компонента

// TODO: добавить тест на добавление родительского компонента
