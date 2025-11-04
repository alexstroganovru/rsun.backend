@php
    use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentListResponse;

    /** @var PageComponentListResponse $componentList */
@endphp

@if($componentList->count > 0)
@foreach($componentList->data as $component)
@php($hasTemplate = View::exists('http_project::ximiia.components.' . $component->type->getSlug(). '.index'))
@includeWhen($hasTemplate, 'http_project::ximiia.components.' . $component->type->getSlug(). '.index', ['component' => $component])
@includeUnless($hasTemplate,  'http_project::default.components.' . $component->type->getSlug(). '.index', ['component' => $component])
@endforeach
@endif
