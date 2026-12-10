<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.foundation', [
            'title' => 'Admin Dashboard',
            'description' =>
                'Welcome to the BraBunBon administration panel.',
        ]);
    }
}
