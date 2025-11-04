<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Resources\Payment\Invoice;

use App\Models\AbstractModel;
use Http\Admin\Module\Enums\Contracts\SubgroupEnumContract;
use Http\Admin\Module\Enums\PaymentSubgroupEnum;
use Http\Admin\Module\MoonShine\Resources\Payment\AbstractPaymentResource;
use Illuminate\Pagination\LengthAwarePaginator;
use MoonShine\MenuManager\Attributes\Group;
use MoonShine\MenuManager\Attributes\Order;
use MoonShine\MenuManager\Attributes\SkipMenu;
use MoonShine\Support\Attributes\Icon;
use Payment\Invoice\Module\Entities\Invoice;

#[Icon('document-chart-bar')]
#[Group('admin.pages.payment.title', 'shopping-bag', translatable: true)]
#[Order(2)]
#[SkipMenu]
final class InvoicePaymentResource extends AbstractPaymentResource
{
    public string $model = Invoice::class;

    public SubgroupEnumContract|PaymentSubgroupEnum $subgroup = PaymentSubgroupEnum::INVOICE;

    protected function queryItemList(): LengthAwarePaginator
    {
        // TODO: Implement queryItemList() method.
    }

    protected function queryItem(): AbstractModel
    {
        // TODO: Implement queryItem() method.
    }

    protected function queryCreateItem(array $data): AbstractModel
    {
        // TODO: Implement queryCreateItem() method.
    }

    protected function queryUpdateItem(array $data): AbstractModel
    {
        // TODO: Implement queryUpdateItem() method.
    }

    protected function queryDeleteItem(): void
    {
        // TODO: Implement queryDeleteItem() method.
    }
}
