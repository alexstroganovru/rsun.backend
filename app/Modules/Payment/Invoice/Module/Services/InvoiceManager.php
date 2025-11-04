<?php

declare(strict_types=1);

namespace Payment\Invoice\Module\Services;

use Payment\Invoice\Module\Actions\CreateInvoiceAction;
use Payment\Invoice\Module\Data\Invoice\CreateInvoiceData;
use Payment\Invoice\Module\Entities\Invoice;
use Payment\Invoice\Module\Repositories\Contracts\InvoiceRepositoryContract;
use Payment\Invoice\Module\Repositories\InvoiceItemRepository;
use Payment\Invoice\Module\Repositories\InvoiceRepository;
use Payment\Invoice\Module\Services\Contracts\InvoiceServiceContract;

final class InvoiceManager
{
    public static function byNew(CreateInvoiceData $data): InvoiceServiceContract
    {
        return self::service((new CreateInvoiceAction($data))->handle());
    }

    // ---

    public static function service(Invoice $invoice): InvoiceServiceContract
    {
        return self::factory()
            ->withModel($invoice)
            ->make();
    }

    public static function repository(): InvoiceRepositoryContract
    {
        return new InvoiceRepository(
            item: new InvoiceItemRepository()
        );
        // return app()->make(InvoiceRepositoryContract::class); // FIXME: NOT IDEAS WHY NOT WORKING
    }

    // ---

    private static function factory(): InvoiceServiceFactory
    {
        return new InvoiceServiceFactory();
    }
}
