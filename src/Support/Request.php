<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Normalises values supplied by the browser.
 */
final class Request
{
    public static function postString(string $key, bool $trim = true): string
    {
        if (!isset($_POST[$key]) || !is_string($_POST[$key])) {
            return '';
        }

        return $trim ? trim($_POST[$key]) : $_POST[$key];
    }

    public static function queryString(string $key, bool $trim = true): string
    {
        if (!isset($_GET[$key]) || !is_string($_GET[$key])) {
            return '';
        }

        return $trim ? trim($_GET[$key]) : $_GET[$key];
    }

    public static function positiveInt(string $value): ?int
    {
        $number = filter_var($value, FILTER_VALIDATE_INT);

        return $number !== false && $number > 0 ? $number : null;
    }

    public static function method(): string
    {
        return strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
    }

    public static function path(): string
    {
        $path = parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
        if (!is_string($path) || $path === '') {
            $path = '/';
        }

        $basePath = parse_url(BASE_URL, PHP_URL_PATH);
        if (is_string($basePath) && $basePath !== '') {
            if ($path === $basePath) {
                $path = '/';
            } elseif (str_starts_with($path, $basePath . '/')) {
                $path = substr($path, strlen($basePath));
            }
        }

        return '/' . ltrim($path, '/');
    }

    public static function isLoopback(): bool
    {
        return in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
    }
}
