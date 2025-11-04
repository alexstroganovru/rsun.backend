<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Controllers\Web;

use Http\Project\Module\Exceptions\PageNotFound;
use Http\Project\Module\Exceptions\PageTypeNotImplement;
use Http\Project\Module\Http\Responses\PageDefault\PageDefaultResponse;
use Http\Project\Module\Http\Responses\PageProduct\PageProductResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Response;
use Throwable;

class ProjectWebController extends AbstractWebController
{
    public function index(): View|Response
    {
        try {
            $page = $this->service->getIndexPage();

            return view($page->template, [
                'seo' => $page->content->seo,
                'componentList' => $page->content->componentList,
            ]);
        } catch (PageNotFound) {
            return $this->error();
        } catch (Throwable $e) {
            report($e);
            abort(Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function error(): Response
    {
        try {
            $page = $this->service->getErrorPage();

            return response()->view($page->template, [
                'seo' => $page->content->seo,
                'componentList' => $page->content->componentList,
            ], Response::HTTP_NOT_FOUND);
        } catch (PageNotFound) {
            abort(Response::HTTP_NOT_FOUND);
        } catch (Throwable $e) {
            report($e);
            abort(Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function page(string $endpoint): View|Response
    {
        try {
            $page = $this->service->getPage($endpoint);

            if ($page->content instanceof PageDefaultResponse) {
                return view($page->template, [
                    'seo' => $page->content->seo,
                    'breadcrumb' => $page->content->breadcrumb,

                    'componentList' => $page->content->componentList,
                ]);
            }

            if ($page->content instanceof PageProductResponse) {
                return view($page->template, [
                    'seo' => $page->content->seo,
                    'breadcrumb' => $page->content->breadcrumb,

                    'product' => $page->content->product,
                    'siblingList' => $page->content->siblingList,
                ]);
            }

            throw new PageTypeNotImplement();
        } catch (PageNotFound) {
            return $this->error();
        } catch (Throwable $e) {
            report($e);
            abort(Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
