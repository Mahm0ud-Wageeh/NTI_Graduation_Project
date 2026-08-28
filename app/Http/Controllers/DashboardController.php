<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\GymClass;
use App\Models\User;

class DashboardController extends Controller
{

    public function index()
    {

        $stats = [
            'members'  => User::where('role', 'member')->count(),
            'trainers' => User::where('role', 'trainer')->count(),
            'classes'  => GymClass::count(),
            'bookings' => Booking::count(),
        ];

        $activeSubscription = null; 
        $myBookings         = collect(); 
        $myClasses          = collect(); 

        if (auth()->user()->role === 'member') {

            $activeSubscription = auth()->user()->subscriptions()->latest('start_date')->first();

            $myBookings = auth()->user()->bookings()->with('gymClass.trainer.user')->get();
        }

        if (auth()->user()->role === 'trainer') {

            $profile = auth()->user()->trainer;

            $myClasses = $profile
                ? $profile->gymClasses()->withCount('bookings')->get()
                : collect();
        }

        return view('dashboard', compact('stats', 'activeSubscription', 'myBookings', 'myClasses'));
    }
}
