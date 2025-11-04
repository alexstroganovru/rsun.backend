<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Pages\Crud;

use App\Dictionaries\ModelDictionary;
use MoonShine\Contracts\Core\DependencyInjection\FieldsContract;
use MoonShine\Contracts\UI\Collection\TableRowsContract;
use MoonShine\Contracts\UI\ComponentContract;
use MoonShine\Contracts\UI\TableBuilderContract;
use MoonShine\Contracts\UI\TableRowContract;
use MoonShine\Laravel\Collections\Fields;
use MoonShine\Laravel\Pages\Crud\IndexPage as BaseIndexPage;
use MoonShine\UI\Collections\TableCells;
use MoonShine\UI\Collections\TableRows;

abstract class AbstractIndexPage extends BaseIndexPage
{
    use Traits\CrudPage;

    protected bool $hasChildren = false;

    public function getChildFields(): FieldsContract
    {
        return Fields::make($this->childFields());
    }

    protected function childFields(): iterable
    {
        return $this->fields();
    }

    protected function createRootTable(iterable $items): TableBuilderContract
    {
        return parent::getItemsComponent($items, $this->getFields())
            ->rows(fn (TableRowsContract $default) => $this->buildRows($default, $items));
    }

    protected function createChildrenTable(iterable $items): TableBuilderContract
    {
        return parent::getItemsComponent($items, $this->getChildFields())
            ->headRows(TableRows::make())
            ->style('margin: -.25rem 0;')
            ->rows(fn (TableRowsContract $default) => $this->buildRows($default, $items));
    }

    protected function buildRows(TableRowsContract $default, iterable $items): TableRows
    {
        $rows = TableRows::make();

        collect(is_array($items) ? $items : iterator_to_array($items))
            ->each(function ($item, $index) use ($default, &$rows): void {
                $rows->push($default->get($index));

                $item->relationLoaded(ModelDictionary::FIELD_CHILDREN) &&
                $item->{ModelDictionary::FIELD_CHILDREN}->isNotEmpty() &&
                $rows->pushRow(
                    $this->createChildrenRow($item->{ModelDictionary::FIELD_CHILDREN}),
                    builder: static fn (TableRowContract $tr) => $tr->customAttributes([
                        'style' => 'background-color: transparent;',
                    ])
                );
            });

        return $rows;
    }

    protected function createChildrenRow(iterable $items): TableCells
    {
        return TableCells::make()
            ->pushCell(
                $this->getChildIndentorCell(),
                attributes: ['style' => 'vertical-align: top;']
            )
            ->pushCell(
                (string) $this->createChildrenTable($items),
                attributes: ['style' => 'padding: 0', 'colspan' => (count($this->fields()) + 1)]
            );
    }

    protected function getChildIndentorCell(): string
    {
        return '↳';
    }

    final protected function getItemsComponent(iterable $items, FieldsContract $fields): ComponentContract
    {
        if ($this->hasChildren) {
            return $this->createRootTable($items);
        }

        return parent::getItemsComponent($items, $fields);
    }
}
