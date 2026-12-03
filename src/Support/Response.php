<?php

declare(strict_types=1);

namespace App\Support;

/**
 * Small response helpers shared by HTML and JSON endpoints.
 */
final class Response
{
    public static function redirect(string $path): void
    {
        header('Location: ' . Url::to($path));
        exit;
    }

    public static function json(mixed $data, int $status = 200, int $flags = 0): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        header('Cache-Control: no-store');
        echo json_encode($data, $flags);
    }
}
