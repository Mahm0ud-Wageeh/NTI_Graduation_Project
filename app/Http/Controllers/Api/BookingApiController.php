<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\GymClass;
use Illuminate\Http\Request;

class BookingApiController extends Controller
{

    public function store(Request $request)
    {

        $user = $request->user();

        if (!$user || $user->role !== 'member') {
            return response()->json([
                'success' => false,
                'message' => 'Only members can create bookings',
            ], 403);
        }

        $data = $request->validate([
            'member_id' => 'required|exists:users,id',
            'class_id'  => 'required|exists:gym_classes,id',
        ]);

        if ((int) $data['member_id'] !== (int) $user->id) {
            return response()->json([
                'success' => false,
                'message' => 'You can only book classes for yourself',
            ], 403);
        }

        $class = GymClass::findOrFail($data['class_id']);

        $alreadyBooked = Booking::where('member_id', $data['member_id'])
            ->where('class_id', $class->id)
            ->exists();

        if ($alreadyBooked) {
            return response()->json([
                'success' => false,
                'message' => 'This member already booked this class',
            ], 400);
        }

        if ($class->bookings()->count() >= $class->capacity) {
            return response()->json([
                'success' => false,
                'message' => 'Class is full',
            ], 400);
        }

        $booking = Booking::create([
            'member_id' => $data['member_id'],
            'class_id'  => $data['class_id'],
            'status'    => 'booked',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Booking created successfully',
            'data'    => $booking,
        ], 201); 
    }
}
