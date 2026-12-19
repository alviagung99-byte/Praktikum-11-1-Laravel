<?php
use Nwidart\Modules\Activators\FileActivator;
use Nwidart\Modules\Providers\ConsoleServiceProvider;
return [
    'namespace' => 'Modules',
    'vapor_maintenance_mode' => env('VAPOR_MAINTENANCE_MODE', false),
    'stubs' => ['enabled'=>false,'path'=>base_path('vendor/nwidart/laravel-modules/src/Commands/stubs'),'files'=>['routes/web'=>'routes/web.php','routes/api'=>'routes/api.php','views/index'=>'resources/views/index.blade.php','views/master'=>'resources/views/components/layouts/master.blade.php','scaffold/config'=>'config/config.php','composer'=>'composer.json','assets/js/app'=>'resources/assets/js/app.js','assets/sass/app'=>'resources/assets/sass/app.scss','vite'=>'vite.config.js','package'=>'package.json'],'replacements'=>[],'gitkeep'=>true],
    'paths' => [
        'modules'=>base_path('app/Modules'), 'assets'=>public_path('modules'), 'migration'=>base_path('database/migrations'), 'app_folder'=>'app/',
        'generator'=>[
            'actions'=>['path'=>'app/Actions','generate'=>false], 'channels'=>['path'=>'app/Broadcasting','generate'=>false], 'command'=>['path'=>'app/Console','generate'=>false], 'component-class'=>['path'=>'app/View/Components','generate'=>false], 'emails'=>['path'=>'app/Emails','generate'=>false], 'event'=>['path'=>'app/Events','generate'=>false], 'jobs'=>['path'=>'app/Jobs','generate'=>false], 'listener'=>['path'=>'app/Listeners','generate'=>false], 'model'=>['path'=>'app/Models','generate'=>false], 'notifications'=>['path'=>'app/Notifications','generate'=>false], 'observer'=>['path'=>'app/Observers','generate'=>false], 'policies'=>['path'=>'app/Policies','generate'=>false], 'provider'=>['path'=>'app/Providers','generate'=>true], 'repository'=>['path'=>'app/Repositories','generate'=>false], 'resource'=>['path'=>'app/Transformers','generate'=>false], 'rules'=>['path'=>'app/Rules','generate'=>false], 'controller'=>['path'=>'app/Http/Controllers','generate'=>true], 'filter'=>['path'=>'app/Http/Middleware','generate'=>false], 'request'=>['path'=>'app/Http/Requests','generate'=>false], 'config'=>['path'=>'config','generate'=>true], 'factory'=>['path'=>'database/factories','generate'=>false], 'migration'=>['path'=>'database/migrations','generate'=>false], 'seeder'=>['path'=>'database/seeders','generate'=>false], 'lang'=>['path'=>'lang','generate'=>false], 'assets'=>['path'=>'resources/assets','generate'=>false], 'views'=>['path'=>'resources/views','generate'=>false], 'inertia'=>['path'=>'resources/js/Pages','generate'=>false], 'routes'=>['path'=>'routes','generate'=>true], 'test-feature'=>['path'=>'tests/Feature','generate'=>false], 'test-unit'=>['path'=>'tests/Unit','generate'=>false],
        ],
    ],
    'auto-discover'=>['migrations'=>true,'translations'=>false],
    'commands'=>ConsoleServiceProvider::defaultCommands()->merge([])->toArray(),
    'scan'=>['enabled'=>false,'paths'=>[base_path('vendor/*/*')]],
    'composer'=>['vendor'=>env('MODULE_VENDOR','sipustaka'),'author'=>['name'=>'SiPustaka','email'=>'admin@sipustaka.test'],'composer-output'=>false],
    'register'=>['translations'=>true,'files'=>'register'],
    'activators'=>['file'=>['class'=>FileActivator::class,'statuses-file'=>base_path('modules_statuses.json')]],
    'activator'=>'file',
    'inertia'=>['frontend'=>'react'],
];
