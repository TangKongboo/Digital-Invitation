<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use Illuminate\Support\Facades\Auth;
use App\Models\Wish;

class RSVPDashboardController extends Controller
{
    public function index($id)
    {
        $invitation = Invitation::with(
            'rsvps',
            'wishes'
        )->findOrFail($id);

        // Authorize user
        if ($invitation->user_id != Auth::id()) {
            abort(403);
        }

        // Get attendance stats
        $attendanceYes = $invitation->rsvps()->where('attendance', 'yes')->count();
        $attendanceNo = $invitation->rsvps()->where('attendance', 'no')->count();
        $totalGuests = $invitation->rsvps()->sum('number_of_guests') ?? 0;

        return view(
            'dashboard.rsvps.index',
            compact('invitation', 'attendanceYes', 'attendanceNo', 'totalGuests')
        );
    }
}