<?php

declare(strict_types=1);

namespace Tests;

use Orchestra\Testbench\Concerns\WithWorkbench;
use Orchestra\Testbench\TestCase as Orchestra;
use Spatie\LaravelData\LaravelDataServiceProvider;
use Spatie\MediaLibrary\MediaLibraryServiceProvider;

class ModulesTestCase extends Orchestra
{
    use WithWorkbench;

    public static function applicationBasePath(): string
    {
        return __DIR__.'/../storage/skeleton';
    }

    protected function getPackageProviders($app): array
    {
        return [
            LaravelDataServiceProvider::class,
            MediaLibraryServiceProvider::class,
        ];
    }
}
