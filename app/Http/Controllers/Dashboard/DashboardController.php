<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Invitation;
use App\Models\RSVP;
use App\Models\Gallery;
use App\Models\InvitationView;
use App\Models\Wish;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        $totalInvitations = Invitation::where('user_id', $userId)->count();
        $totalRSVP = RSVP::whereHas('invitation', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })->count();
        $totalWishes = Wish::whereHas('invitation', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })->count();
        $totalViews = InvitationView::whereHas('invitation', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })->count();

        // Get user's invitations with counts
        $invitations = Invitation::where('user_id', $userId)
            ->withCount(['rsvps', 'views', 'wishes', 'galleries'])
            ->latest()
            ->take(6)
            ->get();

        return view(
            'dashboard',
            compact(
                'totalInvitations',
                'totalRSVP',
                'totalWishes',
                'totalViews',
                'invitations'
            )
        );
    }
}
