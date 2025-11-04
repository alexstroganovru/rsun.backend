@extends('http_project::default.layouts.base')
@php
    use Http\Project\Module\Http\Responses\PageProduct\Product\ProductResponse;
    use Http\Project\Module\Http\Responses\PageProduct\Product\ProductListResponse;

    /** @var ProductResponse $product */
    /** @var ProductListResponse $siblingList */
@endphp

@section('wrap')
    <h1>Product</h1>
    <p>Template: Default</p>
@endsection
