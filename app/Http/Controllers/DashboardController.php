<?php

namespace App\Http\Controllers;

use App\Models\Concert;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $concerts = Concert::latest()->get();
        return view('customer.dashboard', compact('concerts'));
    }
}
