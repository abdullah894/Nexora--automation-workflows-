<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total_users'  => User::count(),
            'admin_users'  => User::where('is_admin', true)->count(),
            'regular_users' => User::where('is_admin', false)->count(),
            'new_today'    => User::whereDate('created_at', today())->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
