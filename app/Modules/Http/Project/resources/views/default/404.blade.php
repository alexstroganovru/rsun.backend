@extends('http_project::default.layouts.base')
@php
    use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentListResponse;

    /** @var PageComponentListResponse $componentList */
@endphp

@section('wrap')
    <h1>Page not found</h1>
    <p>Template: Default</p>

    @includeWhen(
        $componentList instanceof PageComponentListResponse,
        'http_project::default.components.index',
        ['componentList' => $componentList]
    )
@endsection
