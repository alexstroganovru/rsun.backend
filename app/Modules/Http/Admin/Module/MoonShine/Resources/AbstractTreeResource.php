<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources;

use App\Models\AbstractModel;
use Http\Admin\Module\Exceptions\CrudActionNotImplemented;
use Http\Admin\Module\Exceptions\CrudPageNotFound;
use Http\Admin\Module\Exceptions\CrudPageNotImplemented;
use Http\Admin\Module\Services\AdminHttpManager;
use Http\Admin\Module\Services\AdminHttpService;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Leeto\MoonShineTree\Resources\TreeResource as BaseTreeResource;
use MoonShine\Contracts\Core\DependencyInjection\CoreContract;
use MoonShine\Contracts\Core\DependencyInjection\FieldsContract;

abstract class AbstractTreeResource extends BaseTreeResource
{
    protected readonly AdminHttpService $baseService;

    public function __construct(CoreContract $core)
    {
        parent::__construct($core);

        $this->baseService = AdminHttpManager::service();
    }

    // ---

    public function getItems(): array|Collection|EloquentCollection|LengthAwarePaginator
    {
        throw new CrudPageNotImplemented();
    }

    public function findItem(bool $orFail = false): ?AbstractModel
    {
        throw new CrudPageNotImplemented();
    }

    public function save(mixed $item, ?FieldsContract $fields = null): AbstractModel
    {
        $this->getFormPage() === null && throw new CrudPageNotFound();

        if ($fields === null) {
            return parent::save($item, $fields);
        }

        if (! $item || ! $item->exists) {
            return $this->saveCreate($fields);
        }

        return $this->saveUpdate($item, $fields);
    }

    public function saveCreate(FieldsContract $fields): AbstractModel
    {
        throw new CrudPageNotImplemented();
    }

    public function saveUpdate(mixed $item, FieldsContract $fields): AbstractModel
    {
        throw new CrudPageNotImplemented();
    }

    public function delete(mixed $item, ?FieldsContract $fields = null): bool
    {
        throw new CrudActionNotImplemented();
    }

    public function massDelete(array $ids): void
    {
        throw new CrudActionNotImplemented();
    }
}
