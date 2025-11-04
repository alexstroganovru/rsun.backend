@php
    use Http\Project\Module\Http\Responses\Menu\MenuResponse;
    /** @var ?MenuResponse $menu */
@endphp
                <menu class="header-menu">
<?php             ?>@foreach($menu->elements as $menuElement)
                    <li class="{{ isActiveAndChildren($menuElement->endpoint) }}">
                        <a href="{{ $menuElement->endpoint }}">{{ $menuElement->title }}</a>
                    </li>
<?php             ?>@endforeach
                </menu>
