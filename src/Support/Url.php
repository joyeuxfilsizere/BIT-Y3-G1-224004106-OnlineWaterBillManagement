<?php

declare(strict_types=1);

namespace App\Support;

use RuntimeException;

/**
 * Builds application URLs independently of the installation folder.
 */
final class Url
{
    public static function to(string $path = ''): string
    {
        $path = ltrim($path, '/');

        return BASE_URL . ($path === '' ? '' : '/' . $path);
    }

    public static function stylesheet(): string
    {
        $stylesheetPath = BASE_PATH . DIRECTORY_SEPARATOR . 'public'
            . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR . 'css'
            . DIRECTORY_SEPARATOR . 'style.css';
        $modifiedAt = filemtime($stylesheetPath);
        if ($modifiedAt === false) {
            throw new RuntimeException('Unable to determine the stylesheet version.');
        }

        return self::to('assets/css/style.css') . '?v=' . $modifiedAt;
    }
}
