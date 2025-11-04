<?php

declare(strict_types=1);

use App\Commands\Module\ModuleDataMakeCommand;
use App\Commands\Module\ModuleNewCommand;
use Nwidart\Modules\Activators\FileActivator;
use Nwidart\Modules\Providers\ConsoleServiceProvider;

return [
    'namespace' => 'Default',
    'stubs' => [
        'enabled' => true,
        'path' => base_path('stubs/nwidart'),
        'files' => [],
        'replacements' => [
            'routes/web' => ['LOWER_NAME', 'STUDLY_NAME', 'MODULE_NAMESPACE', 'CONTROLLER_NAMESPACE'],
            'routes/api' => ['LOWER_NAME', 'STUDLY_NAME', 'MODULE_NAMESPACE', 'CONTROLLER_NAMESPACE'],
            'vite' => ['LOWER_NAME', 'STUDLY_NAME'],
            'json' => ['LOWER_NAME', 'STUDLY_NAME', 'MODULE_NAMESPACE', 'PROVIDER_NAMESPACE'],
            'views/index' => ['LOWER_NAME'],
            'views/master' => ['LOWER_NAME', 'STUDLY_NAME'],
            'scaffold/config' => ['STUDLY_NAME'],
            'composer' => [
                'LOWER_NAME',
                'STUDLY_NAME',
                'VENDOR',
                'AUTHOR_NAME',
                'AUTHOR_EMAIL',
                'MODULE_NAMESPACE',
                'PROVIDER_NAMESPACE',
                'APP_FOLDER_NAME',
            ],
        ],
        'gitkeep' => false,
    ],
    'paths' => [
        'modules' => base_path('App/Modules/Default'),
        'assets' => public_path('modules'),
        'migration' => base_path('database/migrations'),
        'app_folder' => 'App/Modules/Default',
        'generator' => [
            // app/
            'data' => ['path' => 'Module/Data', 'namespace' => 'Module\Data', 'generate' => true],
            'provider' => ['path' => 'Module/Providers', 'namespace' => 'Module\Providers', 'generate' => true],
            'model' => ['path' => 'Module/Entities', 'namespace' => 'Module\Entities', 'generate' => true],
            'enums' => ['path' => 'Module/Enums', 'namespace' => 'Module/Enums', 'generate' => true],
            'exceptions' => ['path' => 'Module/Exceptions', 'namespace' => 'Module\Exceptions',  'generate' => true],
            'repository' => ['path' => 'Module/Repositories', 'namespace' => 'Module\Repositories', 'generate' => true],
            'services' => ['path' => 'Module/Services', 'namespace' => 'Module\Services', 'generate' => true],

            'event-provider' => ['path' => 'Module/Providers', 'namespace' => 'Module\Providers', 'generate' => false],
            'route-provider' => ['path' => 'Module/Providers', 'namespace' => 'Module\Providers', 'generate' => false],
            'actions' => ['path' => 'Module/Actions', 'namespace' => 'Module\Actions', 'generate' => false],
            'casts' => ['path' => 'Module/Casts', 'namespace' => 'Module/Casts', 'generate' => false],
            'channels' => ['path' => 'Module/Broadcasting', 'namespace' => 'Module/Broadcasting', 'generate' => false],
            'class' => ['path' => 'Module/Classes', 'namespace' => 'Module/Classes', 'generate' => false],
            'command' => ['path' => 'Module/Console', 'namespace' => 'Module/Console', 'generate' => false],
            'component-class' => ['path' => 'Module/View/Components', 'namespace' => 'Module/View/Components', 'generate' => false],
            'emails' => ['path' => 'Module/Emails', 'namespace' => 'Module/Emails', 'generate' => false],
            'event' => ['path' => 'Module/Events', 'namespace' => 'Module/Events', 'generate' => false],
            'jobs' => ['path' => 'Module/Jobs', 'namespace' => 'Module/Jobs', 'generate' => false],
            'helpers' => ['path' => 'Module/Helpers', 'namespace' => 'Module/Helpers', 'generate' => false],
            'interfaces' => ['path' => 'Module/Interfaces', 'namespace' => 'Module/Interfaces', 'generate' => false],
            'listener' => ['path' => 'Module/Listeners', 'namespace' => 'Module/Listeners', 'generate' => false],
            'notifications' => ['path' => 'Module/Notifications', 'namespace' => 'Module/Notifications', 'generate' => false],
            'observer' => ['path' => 'Module/Observers', 'namespace' => 'Module/Observers', 'generate' => false],
            'policies' => ['path' => 'Module/Policies', 'namespace' => 'Module/Policies', 'generate' => false],
            'resource' => ['path' => 'Module/Transformers', 'namespace' => 'Module/Transformers', 'generate' => false],
            'rules' => ['path' => 'Module/Rules', 'namespace' => 'Module/Rules', 'generate' => false],
            'scopes' => ['path' => 'Module/Models/Scopes', 'namespace' => 'Module/Models/Scopes', 'generate' => false],
            'traits' => ['path' => 'Module/Traits', 'namespace' => 'Module/Traits', 'generate' => false],

            // app/Http/
            'controller' => ['path' => 'Module/Http/Controllers', 'namespace' => 'Module/Http/Controllers', 'generate' => false],
            'filter' => ['path' => 'Module/Http/Middleware', 'namespace' => 'Module/Http/Middleware', 'generate' => false],
            'request' => ['path' => 'Module/Http/Requests', 'namespace' => 'Module/Http/Requests', 'generate' => false],

            // config/
            'config' => ['path' => 'config', 'generate' => false],

            // database/
            'factory' => ['path' => 'database/factories', 'namespace' => 'Database/Factories', 'generate' => true],
            'migration' => ['path' => 'database/migrations', 'namespace' => 'Database/Migrations', 'generate' => true],
            'seeder' => ['path' => 'database/seeders', 'namespace' => 'Database/Seeders', 'generate' => true],

            // lang/
            'lang' => ['path' => 'lang', 'generate' => false],

            // resource/
            'assets' => ['path' => 'resources/assets', 'generate' => false],
            'views' => ['path' => 'resources/views', 'generate' => false],
            'component-view' => ['path' => 'resources/views/components', 'generate' => false],

            // routes/
            'routes' => ['path' => 'routes', 'generate' => false],

            // tests/
            'test-unit' => ['path' => 'tests/Unit', 'generate' => true],
            'test-feature' => ['path' => 'tests/Feature', 'generate' => false],
        ],
    ],
    'auto-discover' => [
        'migrations' => true,
        'translations' => false,
    ],
    'commands' => ConsoleServiceProvider::defaultCommands()
        ->merge([
            ModuleDataMakeCommand::class,
            ModuleNewCommand::class,
        ])->toArray(),
    'scan' => [
        'enabled' => true,
        'paths' => [
            base_path('App/Modules/Default'),
            base_path('App/Modules/Media'),

            base_path('App/Modules/Shop'),
            base_path('App/Modules/Payment'),
            base_path('App/Modules/Warehouse'),

            base_path('App/Modules/Admin'),

            base_path('App/Modules/Project'),

            base_path('App/Modules/Http'),
        ],
    ],
    'composer' => [
        'vendor' => env('MODULE_VENDOR', 'nwidart'),
        'author' => [
            'name' => env('MODULE_AUTHOR_NAME', 'Nicolas Widart'),
            'email' => env('MODULE_AUTHOR_EMAIL', 'n.widart@gmail.com'),
        ],
        'composer-output' => false,
    ],
    'register' => [
        'translations' => true,
        'files' => 'register',
    ],
    'activators' => [
        'file' => [
            'class' => FileActivator::class,
            'statuses-file' => base_path('modules_statuses.json'),
        ],
    ],
    'activator' => 'file',
];
