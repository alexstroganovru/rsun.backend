@php
    use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentResponse;
    use Http\Project\Module\Http\Responses\PageDefault\Component\Category\ComponentCategoryContentResponse;

    /** @var PageComponentResponse $component */

    /** @var ComponentCategoryContentResponse $content */
    $content = $component->content;
@endphp

<section class="component component-product-list">
    <header class="component-header">
        <div class="title">{{ $component->title }}</div>
        <div class="description">{{ $component->annotation }}</div>
        <div class="sort"></div>
    </header>
    <main class="component-main">
<?php  ?>@if($content->productList->count === 0)
        @include('http_project::ximiia.components.category.template.productListEmpty')
<?php  ?>@else
<?php   ?>@foreach($content->productList->data as $product)
        @include('http_project::ximiia.components.category.template.productCard', ['product' => $product])
<?php   ?>@endforeach
<?php  ?>@endif
    </main>
    <footer class="component-footer">
        <div class="pagination">
            <b>1</b>
            <a href="javascript:void(0)">2</a>
            <a href="javascript:void(0)">3</a>
            <span>...</span>
            <a href="javascript:void(0)">10</a>
        </div>
    </footer>
</section>
