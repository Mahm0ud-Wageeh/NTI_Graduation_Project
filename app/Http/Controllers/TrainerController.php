<?php

namespace App\Http\Controllers;

use App\Models\Trainer;
use App\Models\User;
use Illuminate\Http\Request;

class TrainerController extends Controller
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

        $trainers = Trainer::with('user')->get();

        return view('admin.trainers.index', compact('trainers'));
    }

    public function create()
    {
        $this->checkAdmin();

        return view('admin.trainers.create');
    }

    public function store(Request $request)
    {
        $this->checkAdmin();

        $data = $request->validate([
            'name'           => 'required|string|max:100',
            'email'          => 'required|email|unique:users,email',
            'password'       => 'required|min:6',
            'specialization' => 'required|string|max:100',
            'bio'            => 'nullable|string',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'], 
            'role'     => 'trainer',
        ]);

        $user->trainer()->create([
            'specialization' => $data['specialization'],
            'bio'            => $data['bio'] ?? null,
        ]);

        return redirect()->route('admin.trainers.index')->with('success', 'Trainer added successfully');
    }

    public function edit(Trainer $trainer)
    {
        $this->checkAdmin();

        return view('admin.trainers.edit', compact('trainer'));
    }

    public function update(Request $request, Trainer $trainer)
    {
        $this->checkAdmin();

        $data = $request->validate([
            'name'           => 'required|string|max:100',
            'email'          => 'required|email|unique:users,email,' . $trainer->user_id,
            'password'       => 'nullable|min:6', 
            'specialization' => 'required|string|max:100',
            'bio'            => 'nullable|string',
        ]);

        $userData = [
            'name'  => $data['name'],
            'email' => $data['email'],
        ];
        if ($request->filled('password')) {
            $userData['password'] = $data['password']; 
        }
        $trainer->user->update($userData);

        $trainer->update([
            'specialization' => $data['specialization'],
            'bio'            => $data['bio'] ?? null,
        ]);

        return redirect()->route('admin.trainers.index')->with('success', 'Trainer updated successfully');
    }

    public function destroy(Trainer $trainer)
    {
        $this->checkAdmin();

        $trainer->user->delete();

        return redirect()->route('admin.trainers.index')->with('success', 'Trainer deleted');
    }
}
