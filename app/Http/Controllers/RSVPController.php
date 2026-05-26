<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RSVP;
use App\Models\Wish;

class RSVPController extends Controller
{
    public function store(
        Request $request,
        $id
    )
    {
        $request->validate([
            'guest_name' => 'required|string|max:255',
            'attendance' => 'required|in:yes,no',
            'phone' => 'nullable|string|max:20',
            'number_of_guests' => 'nullable|integer|min:1|max:10',
            'message' => 'nullable|string|max:500'
        ]);

        RSVP::create([
            'invitation_id' => $id,
            'guest_name' => $request->guest_name,
            'phone' => $request->phone,
            'attendance' => $request->attendance,
            'number_of_guests' => $request->number_of_guests ?? 1,
            'message' => $request->message
        ]);

        return back()->with(
            'success',
            'Thank you for your RSVP! We look forward to seeing you!'
        );
    }

    public function storeWish(
        Request $request,
        $id
    )
    {
        $request->validate([
            'guest_name' => 'required|string|max:255',
            'message' => 'required|string|max:1000'
        ]);

        Wish::create([
            'invitation_id' => $id,
            'guest_name' => $request->guest_name,
            'message' => $request->message
        ]);

        return back()->with(
            'success',
            'Thank you for your wish! ❤️'
        );
    }
}