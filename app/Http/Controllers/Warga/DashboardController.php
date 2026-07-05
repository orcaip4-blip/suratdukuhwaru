<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;

class DashboardController extends Controller
{
    public function index()
    {
        return view('warga.dashboard');
    }
}
