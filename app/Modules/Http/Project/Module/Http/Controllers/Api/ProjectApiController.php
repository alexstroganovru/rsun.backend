<?php

declare(strict_types=1);

namespace Http\Project\Module\Http\Controllers\Api;

use Http\Project\Module\Exceptions\PageNotFound;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Response;
use Throwable;

class ProjectApiController extends AbstractApiController
{
    public function index(): JsonResponse
    {
        try {
            $page = $this->service->getIndexPage();

            return response()->json($page->content);
        } catch (PageNotFound) {
            return $this->error();
        } catch (Throwable $e) {
            report($e);
            return response()->json(['message' => __('Internal server error')], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function error(): JsonResponse
    {
        try {
            $page = $this->service->getErrorPage();

            return response()->json($page->content);
        } catch (PageNotFound) {
            return response()->json(['message' => __('Page not found')], Response::HTTP_NOT_FOUND);
        } catch (Throwable $e) {
            report($e);
            return response()->json(['message' => __('Internal server error')], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }

    public function page(string $endpoint): JsonResponse
    {
        try {
            $page = $this->service->getPage($endpoint);

            return response()->json($page->content);
        } catch (PageNotFound) {
            return $this->error();
        } catch (Throwable $e) {
            report($e);
            return response()->json(['message' => __('Internal server error')], Response::HTTP_INTERNAL_SERVER_ERROR);
        }
    }
}
