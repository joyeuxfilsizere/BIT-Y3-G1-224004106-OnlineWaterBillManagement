<?php

declare(strict_types=1);

namespace App\Support;

use Throwable;

/**
 * Logs technical failures and returns a safe public response.
 */
final class ErrorHandler
{
    public static function register(): void
    {
        set_exception_handler([self::class, 'handle']);
    }

    public static function handle(Throwable $exception): void
    {
        error_log(sprintf(
            'Unhandled application error on %s: %s in %s:%d',
            $_SERVER['REQUEST_URI'] ?? 'unknown request',
            $exception->getMessage(),
            $exception->getFile(),
            $exception->getLine()
        ));

        if (!headers_sent()) {
            http_response_code(500);
            header('Content-Type: text/html; charset=utf-8');
        }

        if (APP_DEBUG) {
            echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">'
                . '<title>Application error</title></head><body>'
                . '<h1>Application error</h1><p>'
                . View::escape($exception->getMessage())
                . '</p></body></html>';
            return;
        }

        echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8">'
            . '<title>Application error</title></head><body>'
            . '<h1>Something went wrong</h1>'
            . '<p>The request could not be completed. Please try again later.</p>'
            . '</body></html>';
    }
}
