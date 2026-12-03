<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\Dish;
use App\Models\Reservation;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'dishesCount' => Dish::count(),
            'pendingReservations' => Reservation::where('status', 'pending')->count(),
            'unreadMessages' => ContactMessage::where('is_read', false)->count(),
            'latestReservations' => Reservation::latest()->take(5)->get(),
        ]);
    }
}
