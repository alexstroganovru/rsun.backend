<?php

declare(strict_types=1);

namespace Default\Seo\Module\Repositories;

use App\Dictionaries\ModelDictionary;
use DB;
use Default\Seo\Module\Data\Log\UpdateSeoLogData;
use Default\Seo\Module\Data\SeoData;
use Default\Seo\Module\Entities\Contracts\HasSeo;
use Default\Seo\Module\Entities\Seo;
use Default\Seo\Module\Enums\SeoLogTypeEnum;
use Default\Seo\Module\Exceptions\Entity\SeoNotCreated;
use Default\Seo\Module\Exceptions\Entity\SeoNotFound;
use Default\Seo\Module\Exceptions\Entity\SeoNotUpdated;
use Default\Seo\Module\Repositories\Contracts\SeoRepositoryContract;
use Throwable;

final readonly class SeoRepository extends AbstractRepository implements SeoRepositoryContract
{
    public function existsByEntity(HasSeo $model): bool
    {
        return $model->seo()->exists();
    }

    public function findByEntity(HasSeo $model): Seo
    {
        return $model->seo()->first() ?? throw new SeoNotFound();
    }

    public function create(HasSeo $model, SeoData $data): Seo
    {
        try {
            return DB::transaction(static function () use ($model, $data): Seo {
                /** @var Seo $seo */
                $seo = $model->seo()->create($data->toArray());

                $seo->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => SeoLogTypeEnum::NEW,
                    ModelDictionary::FIELD_DATA => $data,
                ]);

                return $seo;
            });
        } catch (Throwable $e) {
            report($e);
            throw new SeoNotCreated($e->getMessage(), previous: $e);
        }
    }

    public function update(HasSeo $model, SeoData $data): void
    {
        $seo = $this->findByEntity($model);

        try {
            DB::transaction(static function () use ($seo, $data): void {
                $seo->logList()->create([
                    ModelDictionary::FIELD_LOG_TYPE => SeoLogTypeEnum::UPDATE,
                    ModelDictionary::FIELD_DATA => UpdateSeoLogData::from(['new_data' => $data]),
                ]);

                $seo->update($data->toArray());
            });
        } catch (Throwable $e) {
            report($e);
            throw new SeoNotUpdated($e->getMessage(), previous: $e);
        }
    }
}
