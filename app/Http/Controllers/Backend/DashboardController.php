<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    // ড্যাশবোর্ড শো করানোর ফাংশন
    public function admin()
    {
        return view('backend.dashboard');
    }
}