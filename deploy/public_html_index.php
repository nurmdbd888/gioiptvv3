<?php
/**
 * cPanel helper: use this file as /home/USER/public_html/index.php
 * when the Laravel project lives OUTSIDE public_html (recommended).
 *
 * Folder layout on the server:
 *   /home/USER/gioiptv/         <- whole Laravel project (app, vendor, storage, .env ...)
 *   /home/USER/public_html/     <- contents of the project's "public" folder + this index.php
 *
 * Preferred: set the domain document root to /home/USER/gioiptv/public in cPanel > Domains
 * and skip this helper. If your project folder has a different name, change $appPath below.
 */

use Illuminate\Http\Request;

define('LARAVEL_START', microtime(true));

$appPath = __DIR__ . '/../gioiptv';

if (file_exists($maintenance = $appPath . '/storage/framework/maintenance.php')) {
    require $maintenance;
}

require $appPath . '/vendor/autoload.php';

$app = require_once $appPath . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$response = $kernel->handle(
    $request = Request::capture()
)->send();

$kernel->terminate($request, $response);
