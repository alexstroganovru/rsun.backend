@php
    use Http\Project\Module\Http\Responses\Menu\MenuResponse;
    /** @var ?MenuResponse $catalogMenu */
@endphp
@extends('http_project::ximiia.layouts.base')

@section('wrap')
    <x-breadcrumbs :breadcrumb="($breadcrumb ?? null)" />

    <section id="wrap">
        <aside class="aside">
            <div class="aside-inner">
                <nav class="aside-main">
<?php         ?>@if(isset($catalogMenu) && !empty($catalogMenu->elements))
                    @include('http_project::ximiia.layouts.menu.catalogMenu', ['menu' => $catalogMenu])
<?php         ?>@endif
                </nav>
                <footer class="aside-footer">
                    <a class="btn js-callback-toggle" href="javascript:void(0)">
                        <i class="icon icon-aside-callback"></i>
                    </a>
                    <a class="btn js-priceList-toggle" href="javascript:void(0)">
                        <span>Получить прайс-лист</span>
                        <i class="icon icon-aside-priceList"></i>
                    </a>
                </footer>
            </div>
        </aside>
        <section class="content">
            <div class="content-inner">
                <main class="content-main">
<?php             ?>@yield('content')
                </main>
            </div>
        </section>
    </section>
@endsection
