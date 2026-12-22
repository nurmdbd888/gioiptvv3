<?php

declare(strict_types=1);

// cPanel runs this after copying the application. It prepares only safe,
// non-secret defaults; database credentials must still be entered by the owner.
$basePath = rtrim($argv[1] ?? dirname(__DIR__), DIRECTORY_SEPARATOR);
$envPath = $basePath . DIRECTORY_SEPARATOR . '.env';
$examplePath = $basePath . DIRECTORY_SEPARATOR . '.env.example';

if (! is_file($envPath) && is_file($examplePath)) {
    copy($examplePath, $envPath);
}

if (is_file($envPath)) {
    $env = file_get_contents($envPath) ?: '';
    $replace = static function (string $contents, string $key, string $value): string {
        $pattern = '/^' . preg_quote($key, '/') . '=.*$/m';
        $line = $key . '=' . $value;
        return preg_match($pattern, $contents) ? (string) preg_replace($pattern, $line, $contents) : rtrim($contents) . PHP_EOL . $line . PHP_EOL;
    };

    if (! preg_match('/^APP_KEY=.+$/m', $env)) {
        $env = $replace($env, 'APP_KEY', 'base64:' . base64_encode(random_bytes(32)));
    }

    if (! preg_match('/^MAINTENANCE_TOKEN=(?!change-this|change-me).{20,}$/m', $env)) {
        $env = $replace($env, 'MAINTENANCE_TOKEN', bin2hex(random_bytes(24)));
    }

    $env = $replace($env, 'APP_ENV', 'production');
    $env = $replace($env, 'APP_DEBUG', 'false');

    file_put_contents($envPath, $env, LOCK_EX);
    @chmod($envPath, 0600);
}

foreach (['storage/framework/cache', 'storage/framework/sessions', 'storage/framework/views', 'storage/logs', 'bootstrap/cache'] as $directory) {
    $path = $basePath . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $directory);
    if (! is_dir($path)) {
        mkdir($path, 0755, true);
    }
}

echo "GIO IPTV deployment bootstrap completed. Configure database values in .env before opening the site.\n";
