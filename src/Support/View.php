<?php

declare(strict_types=1);

namespace App\Support;

use RuntimeException;

/**
 * Renders templates from src/Views.
 */
final class View
{
    public static function escape(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

    public static function render(string $template, array $data = []): void
    {
        $template = trim($template, '/');
        if ($template === '' || str_contains($template, '..')) {
            throw new RuntimeException('Invalid view template.');
        }

        $file = BASE_PATH . DIRECTORY_SEPARATOR . 'src' . DIRECTORY_SEPARATOR . 'Views'
            . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $template) . '.php';
        if (!is_file($file)) {
            throw new RuntimeException('View template not found: ' . $template);
        }

        extract($data, EXTR_SKIP);
        require $file;
    }
}
