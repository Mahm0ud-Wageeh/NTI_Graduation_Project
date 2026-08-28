<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SubscriptionController extends Controller
{

    private function checkAdmin()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Admins only');
        }
    }

    public function index()
    {
        $this->checkAdmin();

        $subscriptions = Subscription::with(['member', 'plan'])->latest('start_date')->get();

        return view('admin.subscriptions.index', compact('subscriptions'));
    }

    public function create()
    {
        $this->checkAdmin();

        $members = User::where('role', 'member')->get();
        $plans   = SubscriptionPlan::all();

        return view('admin.subscriptions.create', compact('members', 'plans'));
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $data = $request->validate([
            'member_id'  => 'required|exists:users,id',
            'plan_id'    => 'required|exists:subscription_plans,id',
            'start_date' => 'required|date',
        ]);

        $plan = SubscriptionPlan::findOrFail($data['plan_id']);

        $endDate = Carbon::parse($data['start_date'])->addDays($plan->duration_days);

        Subscription::create([
            'member_id'  => $data['member_id'],
            'plan_id'    => $data['plan_id'],
            'start_date' => $data['start_date'],
            'end_date'   => $endDate,
            'status'     => 'active',
        ]);

        return redirect()->route('admin.subscriptions.index')->with('success', 'Subscription created successfully');
    }

    public function destroy(Subscription $subscription)
    {
        $this->checkAdmin();

        $subscription->delete();

        return redirect()->route('admin.subscriptions.index')->with('success', 'Subscription deleted');
    }

    public function subscribe(Request $request)
    {
        $user = auth()->user();

        if ($user->role !== 'member') {
            abort(403, 'Only members can subscribe');
        }

        $data = $request->validate([
            'plan_id' => 'required|exists:subscription_plans,id',
        ]);

        $alreadyActive = $user->subscriptions()
            ->where('status', 'active')
            ->where('end_date', '>=', now()->toDateString())
            ->exists();

        if ($alreadyActive) {
            return redirect()->route('dashboard')
                ->with('error', 'You already have an active subscription.');
        }

        $plan = SubscriptionPlan::findOrFail($data['plan_id']);

        Subscription::create([
            'member_id'  => $user->id,
            'plan_id'    => $plan->id,
            'start_date' => now(),
            'end_date'   => now()->addDays($plan->duration_days),
            'status'     => 'active',
        ]);

        return redirect()->route('dashboard')
            ->with('success', "You are now subscribed to the {$plan->name} Plan!");
    }
}
