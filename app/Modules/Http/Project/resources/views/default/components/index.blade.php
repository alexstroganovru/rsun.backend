@php
    use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentListResponse;

    /** @var PageComponentListResponse $componentList */
@endphp

@if($componentList->count > 0)
    @foreach($componentList->data as $component)
        @include('http_project::default.components.' . $component->type->getSlug(). '.index', ['component' => $component])
    @endforeach
@endif
