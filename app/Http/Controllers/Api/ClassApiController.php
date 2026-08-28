<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\GymClass;

class ClassApiController extends Controller
{

    public function index()
    {
        $classes = GymClass::with('trainer.user')->get();

        return response()->json([
            'success' => true,
            'count'   => $classes->count(),
            'data'    => $classes,
        ]);
    }

    public function show($id)
    {
        $class = GymClass::with('trainer.user')->find($id);

        if (!$class) {
            return response()->json([
                'success' => false,
                'message' => 'Class not found',
            ], 404);
        }

        $booked = $class->bookings()->count();

        return response()->json([
            'success'      => true,
            'data'         => $class,
            'bookings_count' => $booked,
            'spots_left'   => max(0, $class->capacity - $booked),
            'is_full'      => $booked >= $class->capacity,
        ]);
    }
}
