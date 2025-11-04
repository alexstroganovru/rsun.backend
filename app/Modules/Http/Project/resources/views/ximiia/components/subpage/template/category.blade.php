@php
    use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentResponse;
    use Http\Project\Module\Http\Responses\PageDefault\Component\Subpage\ComponentSubpageContentResponse;

    /** @var PageComponentResponse $component */

    /** @var ComponentSubpageContentResponse $content */
    $content = $component->content;
@endphp
<section class="component component-category-list">
    <main class="component-main">
<?php ?>@foreach($content->pageList->data as $page)
        @include('http_project::ximiia.components.subpage.template.categoryCard', ['page' => $page])
<?php ?>@endforeach
    </main>
</section>
