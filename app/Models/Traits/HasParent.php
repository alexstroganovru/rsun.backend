<?php

declare(strict_types=1);

namespace App\Models\Traits;

use App\Dictionaries\ModelDictionary;
use Illuminate\Database\Eloquent\Builder;
use Kalnoy\Nestedset\NestedSet;
use Kalnoy\Nestedset\NodeTrait;

trait HasParent
{
    use NodeTrait;

    public function initializeHasParent(): void
    {
        $this->hidden[] = NestedSet::LFT;
        $this->hidden[] = NestedSet::RGT;
    }

    public function getParentKey(): string
    {
        return $this->{$this->getParentIdName()};
    }

    public function getParentIdName(): string
    {
        return ModelDictionary::FIELD_PARENT_ID;
    }

    public function siblingsAndRoot(): Builder
    {
        $id = $this->isRoot() ? $this->getKey() : $this->getParentKey();

        return $this->newQuery()
            ->where($this->getKeyName(), $id)
            ->orWhere($this->getParentIdName(), $id)
            ->defaultOrder();
    }
}
