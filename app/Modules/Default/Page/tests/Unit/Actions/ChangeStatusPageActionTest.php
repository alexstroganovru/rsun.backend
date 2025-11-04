<?php

declare(strict_types=1);

use Default\Page\Module\Actions\Page\ChangeStatusPageAction;
use Default\Page\Module\Data\Page\ChangeStatusPageData;
use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Enums\PageStatusEnum;
use Default\Page\Module\Exceptions\Entity\Page\PageNotChangeStatus;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-default', 'module-page');

beforeEach(function (): void {
    $this->pageEntity = createPage();
});

test('should throw an error when trying to change company status to New', function (): void {
    $status = PageStatusEnum::NEW;

    $this->pageEntity->forceFill([PageDictionary::FIELD_STATUS => PageStatusEnum::OFFLINE])->save();

    (new ChangeStatusPageAction($this->pageEntity, ChangeStatusPageData::from(['status' => $status])))->handle();
})
    ->throws(PageNotChangeStatus::class);

test('successfully change page status to Online', function (): void {
    $status = PageStatusEnum::ONLINE;

    (new ChangeStatusPageAction($this->pageEntity, ChangeStatusPageData::from(['status' => $status])))->handle();

    /** @var Page $findPage */
    $findPage = $this->pageEntity->fresh();

    expect($findPage->{PageDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change page status to Offline', function (): void {
    $status = PageStatusEnum::OFFLINE;

    (new ChangeStatusPageAction($this->pageEntity, ChangeStatusPageData::from(['status' => $status])))->handle();

    /** @var Page $findPage */
    $findPage = $this->pageEntity->fresh();

    expect($findPage->{PageDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change page status to Moderation', function (): void {
    $status = PageStatusEnum::MODERATION;

    (new ChangeStatusPageAction($this->pageEntity, ChangeStatusPageData::from(['status' => $status])))->handle();

    /** @var Page $findPage */
    $findPage = $this->pageEntity->fresh();

    expect($findPage->{PageDictionary::FIELD_STATUS})->toBe($status);
});

test('successfully change page status to Draft', function (): void {
    $status = PageStatusEnum::DRAFT;

    (new ChangeStatusPageAction($this->pageEntity, ChangeStatusPageData::from(['status' => $status])))->handle();

    /** @var Page $findPage */
    $findPage = $this->pageEntity->fresh();

    expect($findPage->{PageDictionary::FIELD_STATUS})->toBe($status);
});
