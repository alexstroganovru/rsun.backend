<?php

declare(strict_types=1);

namespace Http\Admin\Module\MoonShine\Pages;

use MoonShine\Laravel\Pages\ProfilePage as BaseProfilePage;
use MoonShine\MenuManager\Attributes\SkipMenu;

#[SkipMenu]
final class ProfilePage extends BaseProfilePage {}
