<?php

declare(strict_types=1);

/**
 * Application bootstrap.
 *
 * Loads configuration, class autoloading and the small set of compatibility
 * helpers still used by the view templates.
 */

$projectRoot = dirname(__DIR__);

$composerAutoload = $projectRoot . '/vendor/autoload.php';
if (is_file($composerAutoload)) {
    require_once $composerAutoload;
} else {
    spl_autoload_register(static function (string $class): void {
        $prefix = 'App\\';
        if (!str_starts_with($class, $prefix)) {
            return;
        }

        $relativeClass = substr($class, strlen($prefix));
        $file = __DIR__ . '/' . str_replace('\\', '/', $relativeClass) . '.php';
        if (is_file($file)) {
            require_once $file;
        }
    });
}

require_once $projectRoot . '/config/config.php';
require_once $projectRoot . '/config/database.php';
require_once __DIR__ . '/Support/helpers.php';

if (PHP_SAPI !== 'cli') {
    App\Support\ErrorHandler::register();
}
