<?php

namespace App\Http\Controllers;

use App\Models\GymClass;
use App\Models\Trainer;
use Illuminate\Http\Request;

class ClassController extends Controller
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

        $classes = GymClass::with('trainer.user')->withCount('bookings')->get();

        return view('admin.classes.index', compact('classes'));
    }

    public function create()
    {
        $this->checkAdmin();

        $trainers = Trainer::all();

        return view('admin.classes.create', compact('trainers'));
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $data = $request->validate([
            'name'       => 'required|string|max:100',

            'trainer_id' => 'required|exists:trainers,id',
            'day'        => 'required|string|in:Saturday,Sunday,Monday,Tuesday,Wednesday,Thursday,Friday',
            'start_time' => 'required',
            'end_time'   => 'required',
            'capacity'   => 'required|integer|min:1',
        ]);

        GymClass::create($data);

        return redirect()->route('admin.classes.index')->with('success', 'Class added successfully');
    }

    public function edit(GymClass $class)
    {
        $this->checkAdmin();

        $trainers = Trainer::all();

        return view('admin.classes.edit', compact('class', 'trainers'));
    }

    public function update(Request $request, GymClass $class)
    {
        $this->checkAdmin();

        $data = $request->validate([
            'name'       => 'required|string|max:100',
            'trainer_id' => 'required|exists:trainers,id',
            'day'        => 'required|string|in:Saturday,Sunday,Monday,Tuesday,Wednesday,Thursday,Friday',
            'start_time' => 'required',
            'end_time'   => 'required',
            'capacity'   => 'required|integer|min:1',
        ]);

        $class->update($data);

        return redirect()->route('admin.classes.index')->with('success', 'Class updated successfully');
    }

    public function destroy(GymClass $class)
    {
        $this->checkAdmin();

        $class->delete();

        return redirect()->route('admin.classes.index')->with('success', 'Class deleted');
    }
}
