<?php

declare(strict_types=1);

namespace Default\Page\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use DB;
use Default\Page\Module\Data\Page\ChangeStatusPageData;
use Default\Page\Module\Data\Page\CreatePageData;
use Default\Page\Module\Data\Page\Log\ChangeStatusPageLogData;
use Default\Page\Module\Data\Page\Log\UpdatePageLogData;
use Default\Page\Module\Data\Page\UpdatePageData;
use Default\Page\Module\Dictionaries\PageDictionary;
use Default\Page\Module\Entities\Page;
use Default\Page\Module\Enums\PageLogTypeEnum;
use Default\Page\Module\Enums\PageStatusEnum;
use Default\Page\Module\Exceptions\Entity\Page\PageNotChangeStatus;
use Default\Page\Module\Exceptions\Entity\Page\PageNotCreated;
use Default\Page\Module\Exceptions\Entity\Page\PageNotDeleted;
use Default\Page\Module\Exceptions\Entity\Page\PageNotFound;
use Default\Page\Module\Exceptions\Entity\Page\PageNotUpdated;
use Default\Page\Module\Repositories\Contracts\PageComponentRepositoryContract;
use Default\Page\Module\Repositories\Contracts\PageRepositoryContract;
use Default\Seo\Module\Dictionaries\SeoDictionary;
use Default\Url\Module\Dictionaries\UrlDictionary;
use Throwable;

final readonly class PageRepository extends AbstractRepository implements PageRepositoryContract
{
    private array $defaultRelationships;

    public function __construct(
        public PageComponentRepositoryContract $component,
    ) {
        $this->defaultRelationships = [];
    }

    public function component(): PageComponentRepositoryContract
    {
        return $this->component;
    }

    // ---

    public function existsById(string $pageId): bool
    {
        return Page::query()->whereKey($pageId)->exists();
    }

    public function existsByPath(string $path): bool
    {
        return Page::query()
            ->withWhereHas(
                UrlDictionary::RELATIONSHIP_URL,
                static fn ($query) => $query->where(UrlDictionary::FIELD_PATH, $path)
            )
            ->exists();
    }

    public function findById(string $pageId): Page
    {
        return Page::query()->whereKey($pageId)->first() ?? throw new PageNotFound();
    }

    public function findByPath(string $path): Page
    {
        return Page::query()
            ->withWhereHas(
                UrlDictionary::RELATIONSHIP_URL,
                static fn ($query) => $query->where(UrlDictionary::FIELD_PATH, $path)
            )
            ->first() ?? throw new PageNotFound();
    }

    public function load(Page $page, string|array $relationship = []): Page
    {
        if (is_string($relationship)) {
            $relationship = ! str_contains($relationship, ',') ? [$relationship] : explode(',', $relationship);
        }

        $relationship = collect($relationship)->map(static fn (string $element) => mb_trim($element))->all();

        $page->load(array_unique(array_merge($relationship, $this->defaultRelationships)));

        return $page;
    }

    public function fresh(Page $page): Page
    {
        $load = [];

        foreach ($this->defaultRelationships as $relationship) {
            $page->relationLoaded($relationship) && $load[] = $relationship;
        }

        ! blank($load) && $page->load($load);

        return $page;
    }

    public function create(CreatePageData $data): Page
    {
        try {
            return DB::transaction(static function () use ($data): Page {
                /** @var Page $page */
                $page = Page::query()->create($data->except(SeoDictionary::RELATIONSHIP_SEO, UrlDictionary::FIELD_SLUG)
                    ->toArray());

                $page->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => PageLogTypeEnum::NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                return $page;
            });
        } catch (Throwable $e) {
            report($e);
            throw new PageNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(Page $page, UpdatePageData $data): void
    {
        try {
            DB::transaction(static function () use ($page, $data): void {
                $page->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => PageLogTypeEnum::UPDATE,
                    ModelDictionary::FIELD_DATA => UpdatePageLogData::from(['new_data' => $data]),
                ]);

                $page->update($data->except(SeoDictionary::RELATIONSHIP_SEO, UrlDictionary::FIELD_SLUG)->toArray());
            });
        } catch (Throwable $e) {
            report($e);
            throw new PageNotUpdated($e->getMessage(), previous: $e);
        }
    }

    public function delete(Page $page): void
    {
        try {
            DB::transaction(static function () use ($page): void {
                $page->logList()->create([ModelDictionary::FIELD_LOG_TYPE => PageLogTypeEnum::DELETE]);
                $page->delete();
            });
        } catch (Throwable $e) {
            report($e);
            throw new PageNotDeleted($e->getMessage(), previous: $e);
        }
    }

    public function changeStatus(Page $page, ChangeStatusPageData $data): void
    {
        try {
            DB::transaction(static function () use ($page, $data): void {
                $page->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => PageLogTypeEnum::CHANGE_STATUS,
                    ModelDictionary::FIELD_DATA => ChangeStatusPageLogData::from([
                        'old_status' => $page->{PageDictionary::FIELD_STATUS} ?? PageStatusEnum::default(),
                        'new_status' => $data->status,
                        'data' => $data->data,
                    ]),
                ]);

                $page->statusList()->create([
                    ModelDictionary::FIELD_STATUS => $data->status,
                    ModelDictionary::FIELD_STATUS_NOTES => $data->notes,
                ]);

                $page->forceFill([PageDictionary::FIELD_STATUS => $data->status])->save();
            });
        } catch (Throwable $e) {
            report($e);
            throw new PageNotChangeStatus($e->getMessage(), previous: $e);
        }
    }
}
