<?php

declare(strict_types=1);

namespace App\Models\Traits\Slug;

use App\Models\Traits\HasParent;
use Default\Url\Module\Dictionaries\UrlDictionary;

trait HasSlugPath
{
    use HasParent;
    use HasSlug;

    public function getPathFieldName(): string
    {
        return UrlDictionary::FIELD_PATH;
    }

    public function generatePath(): static
    {
        $slug = $this->{$this->getSlugFieldName()} ?? $this->generateUniqueSlug();
        $getPathFieldName = $this->getPathFieldName();

        $this->{$getPathFieldName} = ($this->isRoot() ? '/'.$slug : $this->parent->{$getPathFieldName}.$slug).'/';

        return $this;
    }

    public function updateDescendantsPaths(): void
    {
        $descendants = $this->descendants()->defaultOrder()->get();

        $descendants->push($this)->linkNodes()->pop();

        $descendants->each(static fn (self $model): self => $model->generatePath()->save());
    }

    protected static function bootHasSlugPath(): void
    {
        static::creating(static function (self $model): void {
            $model->generatePath();
        });

        static::saving(static function (self $model): void {
            $model->isDirty($model->getSlugFieldName(), $model->getParentIdName()) &&
            $model->generatePath();
        });

        static::saved(static function (self $model): void {
            static $updating = false;

            if (! $updating && $model->isDirty($model->getPathFieldName())) {
                $updating = true;

                $model->updateDescendantsPaths();

                $updating = false;
            }
        });
    }
}
