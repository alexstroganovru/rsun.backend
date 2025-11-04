<?php

declare(strict_types=1);

namespace Default\Seo\Module\Services;

use Default\Seo\Module\Data\SeoData;
use Default\Seo\Module\Entities\Contracts\HasSeo;
use Default\Seo\Module\Entities\Seo;
use Default\Seo\Module\Exceptions\Entity\SeoFound;
use Default\Seo\Module\Exceptions\Entity\SeoNotFound;
use Default\Seo\Module\Repositories\Contracts\SeoRepositoryContract;
use Default\Seo\Module\Services\Contracts\SeoServiceContract;

final class SeoService extends AbstractService implements SeoServiceContract
{
    public function __construct(
        private readonly SeoRepositoryContract $repository,
    ) {}

    public function create(HasSeo $model, SeoData $data): Seo
    {
        $this->repository->existsByEntity($model) && throw new SeoFound();

        $seo = $this->repository->create($model, $data);
        $model->clearSeoCache();

        return $seo;
    }

    public function update(HasSeo $model, SeoData $data): void
    {
        ! $this->repository->existsByEntity($model) && throw new SeoNotFound();

        $this->repository->update($model, $data);
        $model->clearSeoCache();
    }
}
