<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;

class MemberApiController extends Controller
{

    public function subscription($id)
    {

        $member = User::where('role', 'member')->find($id);

        if (!$member) {
            return response()->json([
                'success' => false,
                'message' => 'Member not found',
            ], 404);
        }

        $subscription = $member->subscriptions()->with('plan')->latest('start_date')->first();

        if (!$subscription) {
            return response()->json([
                'success'          => true,
                'has_subscription' => false,
                'message'          => 'This member has no subscription yet',
            ]);
        }

        $isExpired = now()->toDateString() > $subscription->end_date;

        return response()->json([
            'success'          => true,
            'has_subscription' => true,
            'data'             => [
                'member_name' => $member->name,
                'plan_name'   => $subscription->plan->name,
                'price'       => $subscription->plan->price,
                'start_date'  => $subscription->start_date,
                'end_date'    => $subscription->end_date,
                'status'      => $isExpired ? 'expired' : 'active',
            ],
        ]);
    }
}
