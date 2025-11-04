@php
    use Http\Project\Module\Http\Responses\Menu\MenuResponse;
    /** @var ?MenuResponse $menu */
@endphp
                    <menu>
<?php             ?>@foreach($menu->elements as $menuElement)
                        <li class="{{ isActiveAndChildren($menuElement->endpoint) }}">
                            <div class="link">
                                <a href="{{ $menuElement->endpoint }}">{{ $menuElement->title }}</a>
<?php                     ?>@if(!empty($menuElement->children))
                                <button class="js-aside-menu-toggle">
                                    <i class="icon icon-aside-menu-toggle"></i>
                                </button>
<?php                     ?>@endif
                            </div>
<?php                 ?>@if(!empty($menuElement->children))
                            <div class="submenu">
                                <ul>
<?php                         ?>@foreach($menuElement->children as $menuSubElement)
                                    <li class="{{ isActiveAndChildren($menuSubElement->endpoint) }}">
                                        <a href="{{ $menuSubElement->endpoint }}">{{ $menuSubElement->title }}</a>
                                    </li>
<?php                         ?>@endforeach
                                </ul>
                            </div>
<?php                 ?>@endif
                        </li>
<?php             ?>@endforeach
                    </menu>
