<?php

declare(strict_types=1);

use App\Services\InputValidator;
use App\Support\Auth;
use App\Support\Csrf;
use App\Support\Flash;
use App\Support\Request;
use App\Support\Response;
use App\Support\Url;
use App\Support\View;

/**
 * Compatibility helpers kept for concise view templates. Application rules
 * and state live in the support and service classes above.
 */

function e(mixed $value): string
{
    return View::escape($value);
}

function app_url(string $path = ''): string
{
    return Url::to($path);
}

function app_stylesheet_url(): string
{
    return Url::stylesheet();
}

function redirect(string $path): void
{
    Response::redirect($path);
}

function set_flash(string $type, string $message): void
{
    Flash::set($type, $message);
}

function get_flash(): ?array
{
    return Flash::get();
}

function csrf_token(): string
{
    return Csrf::token();
}

function csrf_field(): string
{
    return Csrf::field();
}

function csrf_is_valid(): bool
{
    return Csrf::validate();
}

function post_string(string $key, bool $trim = true): string
{
    return Request::postString($key, $trim);
}

function positive_int(string $value): ?int
{
    return Request::positiveInt($value);
}

function current_user(): ?array
{
    return Auth::user();
}

function require_login(): void
{
    Auth::requireLogin();
}

function require_role(array $allowedRoles): void
{
    Auth::requireRole($allowedRoles);
}

function is_valid_date(string $value): bool
{
    return InputValidator::isValidDate($value);
}

function is_valid_billing_month(string $value): bool
{
    return InputValidator::isValidBillingMonth($value);
}

function is_valid_username(string $username): bool
{
    return InputValidator::isValidUsername($username);
}

function is_valid_email(string $email): bool
{
    return InputValidator::isValidEmail($email);
}

function validate_login_input(string $login, string $password): array
{
    return \App\Services\LoginValidator::validate($login, $password);
}

function validate_registration_input(array $input): array
{
    return \App\Services\RegistrationValidator::validate($input);
}
