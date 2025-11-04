<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Controllers\Web;

use App\View\Components\Breadcrumbs\BreadcrumbData;
use App\View\Components\Breadcrumbs\BreadcrumbElementData;
use Http\Project\Module\Services\Contracts\ProjectOrderHttpServiceContract;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Project\Default\Module\Data\Order\GetProjectOrderData;
use Project\Default\Module\Exceptions\Entity\Order\ProjectOrderNotFound;
use Spatie\LaravelData\DataCollection;
use Throwable;

class ProjectOrderWebController extends AbstractWebController
{
    private ProjectOrderHttpServiceContract $serviceOrder;

    public function __construct()
    {
        parent::__construct();

        $orderId = request()->route('orderId');

        abort_if($orderId === null, Response::HTTP_NOT_FOUND);

        try {
            $this->serviceOrder = $this->service->order(GetProjectOrderData::from(['orderId' => $orderId]));
        } catch (ProjectOrderNotFound) {
            abort(Response::HTTP_NOT_FOUND);
        } catch (Throwable $e) {
            report($e);
            abort(Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function show(): View
    {
        try {
            return view($this->service->generateTemplateName('order.show'), [
                'breadcrumb' => new BreadcrumbData(
                    breadcrumbs: BreadcrumbElementData::collect(
                        collect([BreadcrumbElementData::from(['title' => 'Заказ'])]),
                        DataCollection::class
                    )
                ),

                'order' => $this->serviceOrder->getData(),
            ]);
        } catch (Throwable $e) {
            report($e);
            abort(Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
