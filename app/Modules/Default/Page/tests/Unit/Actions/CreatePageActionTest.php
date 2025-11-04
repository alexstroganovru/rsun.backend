<?php

declare(strict_types=1);

use Default\Page\Module\Actions\Page\CreatePageAction;
use Default\Page\Module\Data\Page\CreatePageData;
use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Page\Module\Exceptions\Entity\Page\PageParentNotFound;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Default\Url\Module\Exceptions\Entity\UrlNotUnique;
use Default\Url\Module\Exceptions\Entity\UrlParentNotAccess;

uses(Tests\ModulesTestCase::class)
    ->group('actions', 'modules', 'modules-default', 'module-page');

test('successfully created new page byAutoslug', function (): void {
    $data = CreatePageData::from(makePageData());

    $page = (new CreatePageAction($data))->handle();

    expect($page->title)->toBe($data->title)
        ->and($page->annotation)->toBe($data->annotation)
        ->and($page->endpoint)->toBe('/'.str($data->title)->slug()->toString());
});

test('successfully created new page bySlug', function (): void {
    $data = CreatePageData::from(makePageData([UrlDictionary::FIELD_SLUG => str(Str::random(10))->slug()->toString()]));

    $page = (new CreatePageAction($data))->handle();

    expect($page->title)->toBe($data->title)
        ->and($page->annotation)->toBe($data->annotation)
        ->and($page->url->slug)->toBe($data->slug)
        ->and($page->endpoint)->toBe('/'.$data->slug);
});

test('successfully created new children page', function (): void {
    $parentPage = createPageWithUrl();

    $data = CreatePageData::from(makePageData([PageDictionary::FIELD_PARENT_ID => $parentPage->getKey()]));

    $page = (new CreatePageAction($data))->handle();

    expect($page->getParentKey())->toBe($data->parent_id)
        ->and($page->endpoint)->toBe($parentPage->endpoint.'/'.$page->url->slug);
});

test('should throw an error when the parent page has stop extension(.html) in url', function (): void {
    $page = createPageWithUrl([UrlDictionary::FIELD_SLUG => 'test.html']);

    (new CreatePageAction(CreatePageData::from(makePageData([
        PageDictionary::FIELD_PARENT_ID => $page->getKey(),
    ]))))->handle();
})
    ->throws(UrlParentNotAccess::class);

test('should throw an error when page has not unique url', function (): void {
    $slug = str(Str::random(10))->slug()->toString();

    createPageWithUrl([UrlDictionary::FIELD_SLUG => $slug]);

    (new CreatePageAction(CreatePageData::from(makePageData([UrlDictionary::FIELD_SLUG => $slug, 'regenerateSlug' => false]))))->handle();
})
    ->throws(UrlNotUnique::class)
    ->skip('This test not worked because flag regenerateSlug always true');

test('should throw an error when the parent page not found', function (): void {
    (new CreatePageAction(CreatePageData::from(makePageData([
        PageDictionary::FIELD_PARENT_ID => Str::uuid()->toString(),
    ]))))->handle();
})
    ->throws(PageParentNotFound::class);
