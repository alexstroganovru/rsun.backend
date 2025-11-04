<?php

declare(strict_types=1);

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-default', 'module-url');

use Default\Url\Module\Data\CreateUrlData;
use Default\Url\Module\Data\UpdateUrlData;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Default\Url\Module\Entities\Contracts\HasUrl;
use Default\Url\Module\Entities\Url;
use Default\Url\Module\Exceptions\Entity\UrlFound;
use Default\Url\Module\Exceptions\Entity\UrlNotFound;
use Default\Url\Module\Exceptions\Entity\UrlNotUnique;
use Default\Url\Module\Exceptions\Entity\UrlParentNotAccess;
use Default\Url\Module\Repositories\Contracts\UrlRepositoryContract;
use Default\Url\Module\Services\UrlService;
use Illuminate\Database\Eloquent\Collection;

test('creates a new URL', function (): void {
    $repository = mock(UrlRepositoryContract::class);
    $repository->shouldReceive('existsByEntity')->andReturn(false);
    $repository->shouldReceive('existsByPath')->andReturn(false);
    $repository->shouldReceive('create')->andReturn(new Url());

    $model = mock(HasUrl::class);

    $service = new UrlService($repository);
    $result = $service->create($model, makeCreateUrlData());

    expect($result)->toBeInstanceOf(Url::class);
});

test('should throw an error when URL already exists when creating', function (): void {
    $repository = mock(UrlRepositoryContract::class);
    $repository->shouldReceive('existsByEntity')->andReturn(true);

    $model = mock(HasUrl::class);

    $service = new UrlService($repository);
    $service->create($model, makeCreateUrlData());
})
    ->throws(UrlFound::class);

test('should throw an error when parent URL is not accessible when creating', function (): void {
    $repository = mock(UrlRepositoryContract::class);
    $repository->shouldReceive('existsByEntity')->andReturn(false);
    $repository->shouldReceive('findById')
        ->andReturn(new Url([UrlDictionary::FIELD_SLUG => 'parent', UrlDictionary::FIELD_PATH => 'parent.html']));

    $model = mock(HasUrl::class);

    $service = new UrlService($repository);
    $service->create($model, makeCreateUrlData(['parent_id' => Str::uuid()->toString(), 'parent_type' => 'page']));
})
    ->throws(UrlParentNotAccess::class);

test('should throw an error when URL path is not unique when creating', function (): void {
    $repository = mock(UrlRepositoryContract::class);
    $repository->shouldReceive('existsByEntity')->andReturn(false);
    $repository->shouldReceive('existsByPath')->andReturn(true);

    $model = mock(HasUrl::class);

    $service = new UrlService($repository);
    $service->create($model, makeCreateUrlData(['regenerateSlug' => false]));
})
    ->throws(UrlNotUnique::class);

test('updates an existing URL', function (): void {
    $repository = mock(UrlRepositoryContract::class);
    $repository->shouldReceive('existsByEntity')->andReturn(true);
    $repository->shouldReceive('existsByPath')->andReturn(false);
    $repository->shouldReceive('getDescendants')->andReturn(new Collection([]));
    $repository->shouldReceive('update');

    $model = mock(HasUrl::class);
    $model->shouldReceive('clearUrlCache')->andReturn(true);

    $service = new UrlService($repository);
    $service->update($model, makeUpdateUrlData());

    expect(1)->toBeOne();
});

test('should throw an error when URL does not exist when updating', function (): void {
    $repository = mock(UrlRepositoryContract::class);
    $repository->shouldReceive('existsByEntity')->andReturn(false);

    $model = mock(HasUrl::class);

    $service = new UrlService($repository);
    $service->update($model, makeUpdateUrlData());
})
    ->throws(UrlNotFound::class);

function makeUrlData(array $attributes = []): array
{
    return [
        UrlDictionary::FIELD_SLUG => Arr::get($attributes, UrlDictionary::FIELD_SLUG, str()->slug(Str::random())),
        UrlDictionary::FIELD_PARENT_ID => Arr::get($attributes, UrlDictionary::FIELD_PARENT_ID),
        'parent_type' => Arr::get($attributes, 'parent_type'),
        'regenerateSlug' => Arr::get($attributes, 'regenerateSlug', true),
    ];
}
function makeCreateUrlData(array $attributes = []): CreateUrlData
{
    return CreateUrlData::from(makeUrlData($attributes));
}
function makeUpdateUrlData(array $attributes = []): UpdateUrlData
{
    return UpdateUrlData::from(makeUrlData($attributes));
}
