@php
    use App\View\Components\SeoMeta\SeoMetaData;
    use Http\Project\Module\Http\Responses\Basket\BasketResponse;

    /** @var ?SeoMetaData $seo */
    /** @var BasketResponse $basket */
@endphp
        <!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta content="IE=edge" http-equiv="X-UA-Compatible">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1" name="viewport">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <x-seo-meta :seo="($seo ?? null)"/>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet"/>

    {{-- Vite CSS --}}
    {{-- {{ module_vite('build-project', 'resources/assets/sass/app.scss') }} --}}
</head>

<body>

<?php ?>@yield('wrap')

{{-- Vite JS --}}
{{-- {{ module_vite('build-project', 'resources/assets/js/app.js') }} --}}
</body>
