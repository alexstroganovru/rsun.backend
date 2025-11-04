@php
    use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentResponse;
    use Http\Project\Module\Http\Responses\PageDefault\Component\Banner\ComponentBannerContentResponse;

    /** @var PageComponentResponse $component */
@endphp
@includeWhen(
    $component->content instanceof ComponentBannerContentResponse,
    'http_project::ximiia.components.banner.template.'.($component->content->template ?? 'default'),
    ['component' => $component]
)
