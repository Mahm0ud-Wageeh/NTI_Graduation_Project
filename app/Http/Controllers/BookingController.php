<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\GymClass;
use Illuminate\Http\Request;

class BookingController extends Controller
{

    private function checkMember()
    {
        if (!auth()->check() || auth()->user()->role !== 'member') {
            abort(403, 'Members only');
        }
    }

    public function index()
    {
        $this->checkMember();

        $bookings = auth()->user()->bookings()->with('gymClass.trainer.user')->get();

        return view('member.bookings.index', compact('bookings'));
    }

    public function create()
    {
        $this->checkMember();

        $classes = GymClass::with('trainer.user')->withCount('bookings')->get();

        $bookedClassIds = auth()->user()->bookings()->pluck('class_id')->toArray();

        return view('member.bookings.create', compact('classes', 'bookedClassIds'));
    }

    public function store(Request $request)
    {
        $this->checkMember();

        $request->validate([
            'class_id' => 'required|exists:gym_classes,id',
        ]);

        $class = GymClass::findOrFail($request->class_id);
        $memberId = auth()->id(); 

        $alreadyBooked = Booking::where('member_id', $memberId)
            ->where('class_id', $class->id)
            ->exists();

        if ($alreadyBooked) {
            return back()->with('error', 'You already booked this class');
        }

        if ($class->bookings()->count() >= $class->capacity) {
            return back()->with('error', 'Sorry, this class is full');
        }

        Booking::create([
            'member_id' => $memberId,
            'class_id'  => $class->id,
            'status'    => 'booked',
        ]);

        return redirect()->route('bookings.index')->with('success', 'Booking confirmed!');
    }

    public function destroy(Booking $booking)
    {
        $this->checkMember();

        if ($booking->member_id !== auth()->id()) {
            abort(403, 'You can only cancel your own bookings');
        }

        $booking->delete();

        return back()->with('success', 'Booking cancelled');
    }
}
