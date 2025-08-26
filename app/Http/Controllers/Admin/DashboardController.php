<?php

namespace App\Http\Controllers\Admin;

use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends AdminController
{
    public function index(): Response
    {
        return Inertia::render('Admin/Dashboard', [
            'test' => 'Hello from controller!'
        ]);
    }
}