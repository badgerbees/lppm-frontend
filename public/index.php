<?php

/*
|--------------------------------------------------------------------------
| Laravel Front Controller
|--------------------------------------------------------------------------
|
| Register the auto loader for Composer and start the framework. Since
| the application is running in the public folder, we are just
| checking if the request is for a static file, and if so serve it
| by directing the request back to the application's router.
|
*/

define('LARAVEL_START', microtime(true));

if (file_exists($maintenance = __DIR__.'/../storage/framework/maintenance.php')) {
    require $maintenance;
}

require __DIR__.'/../vendor/autoload.php';

$app = require_once __DIR__.'/../bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$response->send();

$kernel->terminate($request, $response);
