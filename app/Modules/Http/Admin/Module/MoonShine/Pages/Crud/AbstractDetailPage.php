<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Pages\Crud;

use MoonShine\Laravel\Pages\Crud\DetailPage as BaseDetailPage;

abstract class AbstractDetailPage extends BaseDetailPage
{
    use Traits\CrudPage;
}
