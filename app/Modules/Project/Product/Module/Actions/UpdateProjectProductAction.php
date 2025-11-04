<?php

declare(strict_types=1);

namespace Project\Product\Module\Actions;

use DB;
use Default\Seo\Module\Services\Contracts\SeoServiceContract;
use Default\Seo\Module\Services\SeoManager;
use Default\Url\Module\Data\UpdateUrlData;
use Default\Url\Module\Services\Contracts\UrlServiceContract;
use Default\Url\Module\Services\UrlManager;
use Project\Default\Module\Entities\Project;
use Project\Product\Module\Data\ProjectProduct\UpdateProjectProductData;
use Project\Product\Module\Entities\ProjectProduct;

final class UpdateProjectProductAction extends AbstractProjectProductAction
{
    private UrlServiceContract $url;

    private SeoServiceContract $seo;

    public function __construct(
        public Project $project,
        public ProjectProduct $projectProduct,
        public UpdateProjectProductData $data
    ) {
        parent::__construct($project, $projectProduct);

        $this->url = UrlManager::service();
        $this->seo = SeoManager::service();
    }

    public function handle(): void
    {
        $this->validate();

        DB::transaction(function (): void {
            $this->repository->update($this->project, $this->projectProduct, $this->data);

            $this->data->slug !== null && $this->data->slug !== $this->projectProduct->url->slug &&
            $this->url->update($this->projectProduct, UpdateUrlData::from([
                ...$this->data->toArray(),
                'slug' => $this->url->generateSlug($this->data->slug ?? $this->data->title),
            ]));

            $this->data->seo !== null && $this->seo->update($this->projectProduct, $this->data->seo);
        });
    }
}
