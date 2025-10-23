<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User; 

class DashboardController extends Controller
{
    public function index()
    {

        $totalUser = User::count();
        $today = now()->toDateString();
        $newToday = User::whereDate('created_at', $today)->count();

        return view('dashboard', compact('totalUser', 'newToday'));
    }
}
