@php
    use Http\Project\Module\Http\Responses\PageDefault\Component\PageComponentResponse;
    use Http\Project\Module\Http\Responses\PageDefault\Component\Text\ComponentTextContentResponse;

    /** @var PageComponentResponse $component */
@endphp
@includeWhen(
    $component->content instanceof ComponentTextContentResponse,
    'http_project::default.components.text.template.'.($component->content->template ?? 'default'),
    ['component' => $component]
)
