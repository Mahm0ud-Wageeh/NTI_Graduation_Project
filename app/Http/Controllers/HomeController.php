<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;

class HomeController extends Controller
{

    public function index()
    {
        return view('home');
    }

    public function plans()
    {
        $plans = SubscriptionPlan::all();

        return view('plans.index', compact('plans'));
    }
}
