<?php

declare(strict_types=1);

/**
 * Single front controller for every HTML page and JSON endpoint.
 */

require dirname(__DIR__) . '/src/bootstrap.php';

use App\Controllers\Api\SearchApiController;
use App\Controllers\AuthController;
use App\Controllers\BillController;
use App\Controllers\CustomerController;
use App\Controllers\DashboardController;
use App\Controllers\HomeController;
use App\Controllers\ReadingController;
use App\Controllers\SetupController;
use App\Controllers\UserController;
use App\Support\Request;
use App\Support\Router;

$router = new Router();

$router
    ->get('/', HomeController::class, 'index')
    ->get('/index.php', HomeController::class, 'index')
    ->get('/login.php', AuthController::class, 'login')
    ->post('/login.php', AuthController::class, 'login')
    ->get('/register.php', AuthController::class, 'register')
    ->post('/register.php', AuthController::class, 'register')
    ->get('/logout.php', AuthController::class, 'logout')
    ->post('/logout.php', AuthController::class, 'logout')
    ->get('/dashboard.php', DashboardController::class, 'index')
    ->get('/customers.php', CustomerController::class, 'index')
    ->postActions('/customers.php', [
        'create' => ['class' => CustomerController::class, 'method' => 'store'],
        'update' => ['class' => CustomerController::class, 'method' => 'update'],
        'delete' => ['class' => CustomerController::class, 'method' => 'delete'],
    ])
    ->get('/readings.php', ReadingController::class, 'index')
    ->postActions('/readings.php', [
        'create' => ['class' => ReadingController::class, 'method' => 'store'],
        'update' => ['class' => ReadingController::class, 'method' => 'update'],
        'delete' => ['class' => ReadingController::class, 'method' => 'delete'],
    ])
    ->get('/bills.php', BillController::class, 'index')
    ->postActions('/bills.php', [
        'create' => ['class' => BillController::class, 'method' => 'store'],
        'update' => ['class' => BillController::class, 'method' => 'update'],
        'delete' => ['class' => BillController::class, 'method' => 'delete'],
    ])
    ->get('/users.php', UserController::class, 'index')
    ->postActions('/users.php', [
        'create_staff' => ['class' => UserController::class, 'method' => 'createStaff'],
        'review_staff' => ['class' => UserController::class, 'method' => 'reviewStaff'],
    ])
    ->get('/api/search.php', SearchApiController::class, 'search')
    ->post('/api/search.php', SearchApiController::class, 'search')
    ->get('/test_connection.php', SetupController::class, 'connection');

$router->dispatch(
    Request::method(),
    Request::path(),
    Request::postString('action')
);
