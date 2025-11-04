@extends('http_project::ximiia.layouts.page')
@php
    use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentListResponse;

    /** @var PageComponentListResponse $componentList */
@endphp

@section('content')
    @includeWhen(
        $componentList instanceof PageComponentListResponse,
        'http_project::ximiia.components.index',
        ['componentList' => $componentList]
    )
@endsection
