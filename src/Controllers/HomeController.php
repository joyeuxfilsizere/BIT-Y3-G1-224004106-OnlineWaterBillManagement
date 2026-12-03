<?php

declare(strict_types=1);

namespace App\Controllers;

use App\Support\Auth;
use App\Support\Response;
use App\Support\View;

class HomeController
{
    public function index(): void
    {
        $user = Auth::user();
        if ($user !== null) {
            Response::redirect('dashboard.php');
        }

        View::render('home/index', ['user' => $user]);
    }
}
