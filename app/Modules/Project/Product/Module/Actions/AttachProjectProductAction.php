<?php

declare(strict_types=1);

namespace Project\Product\Module\Actions;

use DB;
use Default\Page\Module\Entities\Page;
use Default\Seo\Module\Services\Contracts\SeoServiceContract;
use Default\Seo\Module\Services\SeoManager;
use Default\Url\Module\Data\CreateUrlData;
use Default\Url\Module\Exceptions\Entity\UrlParentNotFound;
use Default\Url\Module\Services\Contracts\UrlServiceContract;
use Default\Url\Module\Services\UrlManager;
use Default\Url\Module\Services\UrlService;
use Project\Default\Module\Dictionaries\ProjectDictionary;
use Project\Default\Module\Entities\Project;
use Project\Default\Module\Enums\ProjectStatusEnum;
use Project\Default\Module\Exceptions\Rule\Project\ProjectDisableChange;
use Project\Product\Module\Data\ProjectProduct\AttachProjectProductData;
use Project\Product\Module\Entities\ProjectProduct;
use Shop\Product\Module\Entities\Product;

final class AttachProjectProductAction extends AbstractAction
{
    private UrlServiceContract $url;

    private SeoServiceContract $seo;

    public function __construct(
        public Project $project,
        public Product $product,
        public AttachProjectProductData $data
    ) {
        parent::__construct($project);

        $this->url = UrlManager::service();
        $this->seo = SeoManager::service();
    }

    public function handle(): ProjectProduct
    {
        $this->validate();

        return DB::transaction(function () {
            $projectProduct = $this->repository->attach($this->project, $this->product, $this->data);

            $draftSlug = ($this->data->slug ?? $this->data->title ?? $this->product->title).UrlService::STOP_EXTENSION;
            $this->url->create($projectProduct, CreateUrlData::from([
                'slug' => $this->url->generateSlug($draftSlug),
                ...($this->data->page_id === null ? [] : [
                    'parent_id' => $this->data->page_id,
                    'parent_type' => Page::class, // Page::MORPH_ALIAS // FIXME: NOT IDEAS WHY NOT WORKING
                ]),
            ]));

            $this->data->seo !== null && $this->seo->create($projectProduct, $this->data->seo);

            return $projectProduct;
        });
    }

    public function validate(): void
    {
        ProjectStatusEnum::checkDisableChange($this->project->{ProjectDictionary::FIELD_STATUS}) &&
        throw new ProjectDisableChange();
        // TODO: Добавить это в один класс валидатора повторяется с ProjectAction::validate()

        $this->data->page_id !== null &&
        ! $this->repository->url()->existsById($this->project, $this->data->page_id) &&
        throw new UrlParentNotFound();
    }
}
