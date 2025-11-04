@php
    use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentResponse;
    use Http\Project\Module\Http\Responses\PageDefault\Component\Slider\ComponentSliderContentResponse;

    /** @var PageComponentResponse $component */
@endphp
@includeWhen(
    $component->content instanceof ComponentSliderContentResponse,
    'http_project::default.components.slider.template.'.($component->content->template ?? 'default'),
    ['component' => $component]
)
