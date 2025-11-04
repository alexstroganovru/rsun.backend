<?php

declare(strict_types=1);

Route::get('/', static fn () => 'Welcome to '.config('app.name'));
