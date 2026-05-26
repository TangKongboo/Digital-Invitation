<?php

namespace App\Http\Controllers;

use App\Models\Invitation;
use App\Models\InvitationView;
use Illuminate\Http\Request;

class WeddingController extends Controller
{
    public function show($slug, Request $request)
    {
        $invitation = Invitation::with([
            'rsvps',
            'galleries',
            'wishes'
        ])->where('slug', $slug)->firstOrFail();

        // TRACK VIEW (simple anti-spam by IP)
        InvitationView::firstOrCreate([
            'invitation_id' => $invitation->id,
            'ip' => $request->ip()
        ]);

        return view(
            'templates.' . $invitation->template,
            compact('invitation')
        );
    }
}
