<?php

namespace App\Http\Controllers;

use App\Models\SubscriptionPlan;
use Illuminate\Http\Request;

class PlanController extends Controller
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

        $plans = SubscriptionPlan::all();

        return view('admin.plans.index', compact('plans'));
    }

    public function create()
    {
        $this->checkAdmin();

        return view('admin.plans.create');
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $data = $request->validate([
            'name'          => 'required|string|max:50',
            'price'         => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'description'   => 'nullable|string',
        ]);

        SubscriptionPlan::create($data);

        return redirect()->route('admin.plans.index')->with('success', 'Plan added successfully');
    }

    public function edit(SubscriptionPlan $plan)
    {
        $this->checkAdmin();

        return view('admin.plans.edit', compact('plan'));
    }

    public function update(Request $request, SubscriptionPlan $plan)
    {
        $this->checkAdmin();

        $data = $request->validate([
            'name'          => 'required|string|max:50',
            'price'         => 'required|numeric|min:0',
            'duration_days' => 'required|integer|min:1',
            'description'   => 'nullable|string',
        ]);

        $plan->update($data);

        return redirect()->route('admin.plans.index')->with('success', 'Plan updated successfully');
    }

    public function destroy(SubscriptionPlan $plan)
    {
        $this->checkAdmin();

        $plan->delete();

        return redirect()->route('admin.plans.index')->with('success', 'Plan deleted');
    }
}
