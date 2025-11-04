@php
    use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentResponse;
    use Http\Project\Module\Http\Responses\PageDefault\Component\Multi\ComponentMultiContentResponse;

    /** @var PageComponentResponse $component */

    /** @var ComponentMultiContentResponse $content */
    $content = $component->content;
@endphp
<section class="content multi-component-slider-main">
    @include('http_project::ximiia.components.index', ['componentList' => $content->componentList])
</section>
