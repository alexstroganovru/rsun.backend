<?php

declare(strict_types=1);

use Default\Page\Module\Data\Page\ChangeStatusPageData;
use Default\Page\Module\Data\Page\UpdatePageData;
use Default\Page\Module\Data\PageComponent\CreatePageComponentData;
use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Enums\PageStatusEnum;
use Default\Page\Module\Exceptions\Entity\Page\PageParentNotFound;
use Default\Page\Module\Services\PageManager;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Default\Url\Module\Exceptions\Entity\UrlNotUnique;
use Default\Url\Module\Exceptions\Entity\UrlParentNotAccess;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-default', 'module-page');

beforeEach(function (): void {
    $this->page = createPageWithUrl();

    $this->pageService = PageManager::service($this->page);
});

test('successfully update page', function (): void {
    $data = UpdatePageData::from(makePageData());

    $this->pageService->update($data, refresh: true);

    $findPage = $this->pageService->get();

    expect($findPage->title)->toBe($data->title)
        ->and($findPage->annotation)->toBe($data->annotation);
});

test('successfully updated page slug where this page has children and change children path', function (): void {
    $parent = $this->pageService->get();

    $children = createPageWithUrl();
    $children->forceFill([PageDictionary::FIELD_PARENT_ID => $parent->getKey()])->save();

    $children2 = createPageWithUrl();
    $children2->forceFill([PageDictionary::FIELD_PARENT_ID => $children->getKey()])->save();

    $data = UpdatePageData::from([
        ...$parent->toArray(),
        UrlDictionary::FIELD_SLUG => fake()->slug,
    ]);

    $this->pageService->update($data, refresh: true);

    $parent = $parent->fresh();
    $children = $children->fresh();
    $children2 = $children2->fresh();

    expect($parent->url->slug)->toBe($data->slug)
        ->and($children->url->getPath())->toBe($parent->endpoint.'/'.$children->url->slug)
        ->and($children2->url->getPath())->toBe($children->endpoint.'/'.$children2->url->slug);
});

test('should throw an error when the parent page has stop extension(.html) in url', function (): void {
    $page = createPageWithUrl([UrlDictionary::FIELD_SLUG => 'test.html']);

    $this->pageService->update(UpdatePageData::from(makePageData([
        PageDictionary::FIELD_PARENT_ID => $page->getKey(),
    ])));
})
    ->throws(UrlParentNotAccess::class);

test('should throw an error when page has not unique url', function (): void {
    $slug = str(Str::random(10))->slug()->toString();

    createPageWithUrl([UrlDictionary::FIELD_SLUG => $slug]);

    $this->pageService->update(UpdatePageData::from(makePageData([
        UrlDictionary::FIELD_SLUG => $slug,
        'regenerateSlug' => false,
    ])));
})
    ->throws(UrlNotUnique::class)
    ->skip('This test not worked because flag regenerateSlug always true');

test('should throw an error when the parent page not found', function (): void {
    $this->pageService->update(UpdatePageData::from(makePageData([
        PageDictionary::FIELD_PARENT_ID => Str::uuid(),
    ])));
})
    ->throws(PageParentNotFound::class);

test('successfully delete page', function (): void {
    $this->pageService->delete();

    $existsPage = Page::query()->whereKey($this->page->getKey())->exists();

    expect($existsPage)->toBeFalse();
});

test('successfully change status page ---> Moved to ChangeStatusPageActionTest', function (): void {
    $this->pageService
        ->changeStatus(ChangeStatusPageData::from(['status' => PageStatusEnum::ONLINE]));

    expect(true)->toBeTrue();
});

// ---

test('successfully add new component to page', function (): void {
    $data = CreatePageComponentData::from(makePageComponentData());

    $pageComponent = $this->pageService->addComponent($data);

    $page = $this->pageService->get();

    expect($page->componentList)->toHaveCount(1)
        ->and($pageComponent->type)->toBe($data->type)
        ->and($pageComponent->title)->toBe($data->title)
        ->and($pageComponent->annotation)->toBe($data->annotation)
        ->and($pageComponent->static)->toBe($data->static)
        ->and($pageComponent->protected)->toBe($data->protected);
});

test('successfully get component service and test he methods ---> Moved to InvoiceItemServiceTest', function (): void {
    $this->pageService->component(createPageComponent($this->page));

    expect(true)->toBeTrue();
});

// ---

function makePageData(array $attributes = []): array
{
    return array_filter([
        PageDictionary::FIELD_TITLE => Arr::get($attributes, PageDictionary::FIELD_TITLE, fake()->unique()->sentence.' '
            .Str::random(random_int(5,
                10))),
        UrlDictionary::FIELD_SLUG => Arr::get($attributes, UrlDictionary::FIELD_SLUG),
        PageDictionary::FIELD_ANNOTATION => Arr::get($attributes, PageDictionary::FIELD_ANNOTATION, fake()->sentence),

        PageDictionary::FIELD_PARENT_ID => Arr::get($attributes, PageDictionary::FIELD_PARENT_ID),
        'parent_type' => Arr::get($attributes, 'parent_type'),
    ]);
}

function createPage(array $attributes = []): Page
{
    $attributes = makePageData($attributes);
    unset($attributes['parent_id'], $attributes['parent_type']);

    return Page::factory()->create($attributes)->fresh();
}

function createPageWithUrl(array $attributes = []): Page
{
    $slug = Arr::get($attributes, UrlDictionary::FIELD_SLUG);
    unset($attributes[UrlDictionary::FIELD_SLUG]);

    $page = createPage($attributes);

    ! $slug && $slug = str($page->title)->slug()->toString();

    $page->url()->create([
        UrlDictionary::FIELD_SLUG => $slug,
        UrlDictionary::FIELD_PATH => '/'.$slug,
    ]);
    $page->clearUrlCache();

    return $page->fresh();
}
