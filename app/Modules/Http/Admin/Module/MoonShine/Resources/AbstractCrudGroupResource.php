<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources;

use App\Exceptions\Entity\AbstractEntityNotFound;
use App\Models\AbstractModel;
use Http\Admin\Module\Dictionaries\AdminHttpDictionary;
use Http\Admin\Module\Exceptions\CrudActionNotFound;
use Http\Admin\Module\Exceptions\CrudActionNotImplemented;
use Http\Admin\Module\Exceptions\CrudPageNotFound;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use MoonShine\Contracts\Core\DependencyInjection\FieldsContract;
use MoonShine\Laravel\Enums\Action;

abstract class AbstractCrudGroupResource extends AbstractSubGroupResource
{
    use Traits\ModifyButtons;

    abstract public function getService();

    // ---

    public function getItems(): Collection
    {
        $this->getIndexPage() === null && throw new CrudPageNotFound();

        return $this->queryItemList()->getCollection();
    }

    public function findItem(bool $orFail = false): ?AbstractModel
    {
        $this->getDetailPage() === null && throw new CrudPageNotFound();

        $this->hasAction(Action::VIEW) === false && throw new CrudActionNotFound();

        try {
            return $this->queryItem();
        } catch (AbstractEntityNotFound $e) {
            $orFail && throw $e;

            return null;
        }
    }

    public function saveCreate(?FieldsContract $fields = null): AbstractModel
    {
        $this->hasAction(Action::CREATE) === false && throw new CrudActionNotFound();

        $this->isRecentlyCreated = true;

        return $this->queryCreateItem($fields?->extractValues());
    }

    public function saveUpdate(?FieldsContract $fields = null): AbstractModel
    {
        $this->hasAction(Action::UPDATE) === false && throw new CrudActionNotFound();

        return $this->queryUpdateItem($fields?->extractValues());
    }

    public function delete(mixed $item, ?FieldsContract $fields = null): bool
    {
        $this->hasAction(Action::DELETE) === false && throw new CrudActionNotFound();

        $this->queryDeleteItem();

        return true;
    }

    public function massDelete(array $ids): void
    {
        $this->hasAction(Action::MASS_DELETE) === false && throw new CrudActionNotFound();

        $this->beforeMassDeleting($ids);

        $this->queryDeleteItemList();

        $this->afterMassDeleted($ids);
    }

    abstract protected function queryItemList(): LengthAwarePaginator;

    abstract protected function queryItem(): AbstractModel;

    abstract protected function queryCreateItem(array $data): AbstractModel;

    abstract protected function queryUpdateItem(array $data): AbstractModel;

    abstract protected function queryDeleteItem(): void;

    // abstract protected function queryDeleteItemList(): void;
    protected function queryDeleteItemList(): void
    {
        throw new CrudActionNotImplemented();
    }

    protected function onLoad(): void
    {
        parent::onLoad();

        $this->renderBreadcrumbs();
    }

    private function renderBreadcrumbs(): void
    {
        $breadcrumbs = [
            route(AdminHttpDictionary::ROUTE_PAGE, $this->getGroup()->getSlug()) => __(
                sprintf(AdminHttpDictionary::PATTERN_RESOURCE_TITLE, $this->getGroup()->getSlug())
            ),
            $this->getIndexPageUrl() => $this->getTitle(),
        ];

        $this->getIndexPage()?->breadcrumbs($breadcrumbs);
        $this->getFormPage()?->breadcrumbs([
            ...$breadcrumbs,
            $this->getFormPageUrl() => __(sprintf(
                AdminHttpDictionary::PATTERN_RESOURCE_CRUD_TITLE,
                $this->getGroup()->getSlug(),
                $this->getSubgroup()->getSlug(),
                $this->getItemID()
                    ? AdminHttpDictionary::PAGE_TYPE_FORM_EDIT
                    : AdminHttpDictionary::PAGE_TYPE_FORM_ADD
            )),
        ]);
        $this->getDetailPage()?->breadcrumbs([
            ...$breadcrumbs,
            '#' => __(sprintf(
                AdminHttpDictionary::PATTERN_RESOURCE_CRUD_TITLE,
                $this->getGroup()->getSlug(),
                $this->getSubgroup()->getSlug(),
                AdminHttpDictionary::PAGE_TYPE_DETAIL
            )),
        ]);
    }
}
