<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Invitation;
use App\Models\RSVP;
use App\Models\Gallery;
use App\Models\InvitationView;
use App\Models\Wish;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class AnalyticsController extends Controller
{
    public function index()
    {
        $userId = Auth::id();

        // USER-SPECIFIC STATS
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

        // MONTHLY INVITATIONS (LAST 12 MONTHS)
        $monthlyInvitations = Invitation::where('user_id', $userId)
            ->select(
                DB::raw("COUNT(*) as count"),
                DB::raw("MONTH(created_at) as month")
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->pluck('count', 'month');

        // MONTHLY RSVPS
        $monthlyRSVP = RSVP::whereHas('invitation', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })
            ->select(
                DB::raw("COUNT(*) as count"),
                DB::raw("MONTH(created_at) as month")
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->pluck('count', 'month');

        // ATTENDANCE DATA
        $attendanceYes = RSVP::whereHas('invitation', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })->where('attendance', 'yes')->count();

        $attendanceNo = RSVP::whereHas('invitation', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })->where('attendance', 'no')->count();

        // TOP INVITATION
        $topInvitation = Invitation::where('user_id', $userId)
            ->withCount([
                'rsvps',
                'views',
                'wishes'
            ])
            ->orderBy('views_count', 'desc')
            ->first();

        // RECENT RSVPS
        $recentRSVPs = RSVP::whereHas('invitation', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })->latest()->take(5)->get();

        // MONTHLY VIEWS
        $monthlyViews = InvitationView::whereHas('invitation', function($q) use ($userId) {
            $q->where('user_id', $userId);
        })
            ->select(
                DB::raw("COUNT(*) as count"),
                DB::raw("MONTH(created_at) as month")
            )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->pluck('count', 'month');

        // Prepare chart data with all 12 months
        $chartLabels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        $chartInvitations = [];
        $chartRSVPs = [];
        $chartViews = [];

        for ($i = 1; $i <= 12; $i++) {
            $chartInvitations[] = $monthlyInvitations[$i] ?? 0;
            $chartRSVPs[] = $monthlyRSVP[$i] ?? 0;
            $chartViews[] = $monthlyViews[$i] ?? 0;
        }

        return view('dashboard.analytics', compact(
            'totalInvitations',
            'totalRSVP',
            'totalWishes',
            'totalViews',
            'chartLabels',
            'chartInvitations',
            'chartRSVPs',
            'chartViews',
            'attendanceYes',
            'attendanceNo',
            'topInvitation',
            'recentRSVPs'
        ));
    }
}