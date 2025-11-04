<?php

declare(strict_types=1);

namespace App\Models\Traits\Slug;

use App\Dictionaries\ModelDictionary;
use Str;

trait HasSlug
{
    protected bool $canMassChangeSlug = false;

    protected int|string $fieldByGenerationSlug = 5;

    public function getSlugFieldName(): string
    {
        return ModelDictionary::FIELD_SLUG;
    }

    public function getSlug(): string
    {
        return $this->{$this->getSlugFieldName()};
    }

    public function canMassChangeSlug(): bool
    {
        return $this->canMassChangeSlug;
    }

    public function getFieldBySlug(): string|int
    {
        return $this->fieldByGenerationSlug;
    }

    public function initializeHasSlug(): void
    {
        $this->canMassChangeSlug() &&
        $this->fillable[] = $this->getSlugFieldName();

        $this->guarded[] = $this->getSlugFieldName();
    }

    public static function bootHasSlug(): void
    {
        static::creating(static function (self $model): void {
            blank($model->{$model->getSlugFieldName()}) &&
            $model->{$model->getSlugFieldName()} = $model->generateUniqueSlug();
        });
    }

    public function generateUniqueSlug(): string
    {
        if (is_int($this->getFieldBySlug())) {
            return $this->autogenerateUniqueSlug();
        }

        $slug = Str::slug($this->{$this->getFieldBySlug()});
        $originalSlug = $slug;

        while ($this->checkSlug($slug)) {
            $slug = $originalSlug.'-'.$this->generateSlug(4);
        }

        return $slug;
    }

    private function autogenerateUniqueSlug(): string
    {
        $slug = $this->generateSlug((int) $this->getFieldBySlug());

        while ($this->checkSlug($slug)) {
            $slug = $this->generateSlug($this->getFieldBySlug());
        }

        return $slug;
    }

    private function generateSlug(int $length): string
    {
        return (string) str()->slug(Str::random($length));
    }

    private function checkSlug(string $slug): bool
    {
        return static::query()->where($this->getSlugFieldName(), $slug)->exists();
    }
}
