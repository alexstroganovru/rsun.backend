<?php

declare(strict_types=1);

namespace App\Providers;

abstract class AbstractBindServiceProvider extends AbstractServiceProvider
{
    public function register(): void
    {
        $this->repositories();

        $this->services();
    }

    abstract protected function repositories(): void;
    abstract protected function services(): void;
}
