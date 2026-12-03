<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Field;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('admin.dashboard', [
            'totalFields' => Field::count(),
            'totalUsers' => User::where('role', 'user')->count(),
            'pending' => Booking::where('status', Booking::STATUS_PENDING)->count(),
            'revenue' => (int) Booking::where('status', Booking::STATUS_CONFIRMED)->sum('total_price'),
            'recent' => Booking::with(['user', 'field'])->latest()->take(5)->get(),
        ]);
    }
}
