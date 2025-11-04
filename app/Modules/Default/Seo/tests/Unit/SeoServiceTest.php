<?php

declare(strict_types=1);

use Default\Seo\Module\Data\SeoData;
use Default\Seo\Module\Dictionaries\SeoDictionary;
use Default\Seo\Module\Entities\Contracts\HasSeo;
use Default\Seo\Module\Entities\Seo;
use Default\Seo\Module\Exceptions\Entity\SeoFound;
use Default\Seo\Module\Exceptions\Entity\SeoNotFound;
use Default\Seo\Module\Repositories\Contracts\SeoRepositoryContract;
use Default\Seo\Module\Services\SeoService;

uses(Tests\ModulesTestCase::class)
    ->group('services', 'modules', 'modules-default', 'module-seo');

test('creates a new SEO', function (): void {
    $repository = mock(SeoRepositoryContract::class);
    $repository->shouldReceive('existsByEntity')->andReturn(false);
    $repository->shouldReceive('create')->andReturn(new Seo());

    $model = mock(HasSeo::class);
    $model->shouldReceive('clearSeoCache');

    $service = new SeoService($repository);
    $result = $service->create($model, makeSeoData());

    expect($result)->toBeInstanceOf(Seo::class);
});

test('should throw an error when the SEO already exists when creating', function (): void {
    $repository = mock(SeoRepositoryContract::class);
    $repository->shouldReceive('existsByEntity')->andReturn(true);

    $model = mock(HasSeo::class);

    $service = new SeoService($repository);
    $service->create($model, makeSeoData());
})
    ->throws(SeoFound::class);

test('updates an existing SEO', function (): void {
    $repository = mock(SeoRepositoryContract::class);
    $repository->shouldReceive('existsByEntity')->andReturn(true);
    $repository->shouldReceive('update');

    $model = mock(HasSeo::class);
    $model->shouldReceive('clearSeoCache');

    $service = new SeoService($repository);
    $service->update($model, makeSeoData());

    expect(1)->toBeOne();
});

test('should throw an error when the SEO does not exist when updating', function (): void {
    $repository = mock(SeoRepositoryContract::class);
    $repository->shouldReceive('existsByEntity')->andReturn(false);

    $model = mock(HasSeo::class);

    $service = new SeoService($repository);
    $service->update($model, makeSeoData());
})
    ->throws(SeoNotFound::class);

function makeSeoData(array $attributes = []): SeoData
{
    return SeoData::from([
        SeoDictionary::FIELD_TITLE => Arr::get($attributes, SeoDictionary::FIELD_TITLE),
        SeoDictionary::FIELD_DESCRIPTION => Arr::get($attributes, SeoDictionary::FIELD_DESCRIPTION),
        SeoDictionary::FIELD_KEYWORDS => Arr::get($attributes, SeoDictionary::FIELD_KEYWORDS),
    ]);
}
