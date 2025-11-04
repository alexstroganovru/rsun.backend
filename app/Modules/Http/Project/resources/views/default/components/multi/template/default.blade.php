@php
    use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentResponse;
    use Http\Project\Module\Http\Responses\PageDefault\Component\Multi\ComponentMultiContentResponse;

    /** @var PageComponentResponse $component */

    /** @var ComponentMultiContentResponse $content */
    $content = $component->content;
@endphp
@include('http_project::default.components.index', ['componentList' => $content->componentList])
