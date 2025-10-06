<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Display admin dashboard.
     */
    public function index()
    {
        // Check if user is authenticated (optional - add middleware later)
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        return view('admin.dashboard');
    }

    /**
     * Display users management page.
     */
    public function users()
    {
        return view('admin.users');
    }

    /**
     * Display products management page.
     */
    public function products()
    {
        return view('admin.products');
    }
}