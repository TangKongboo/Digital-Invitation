<?php

namespace App\Http\Controllers\Dashboard;

use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Invitation;

use Illuminate\Support\Str;

class InvitationController extends Controller
{
    public function index()
    {
        $invitations = Invitation::where(
            'user_id',
            Auth::id()
        )->withCount(['rsvps', 'views', 'wishes', 'galleries'])->latest()->get();

        return view(
            'dashboard.invitations.index',
            compact('invitations')
        );
    }

    public function create()
    {
        return view(
            'dashboard.invitations.create-premium'
        );
    }

    public function store(Request $request)
    {
        $eventType = $request->input('event_type');
        
        $baseRules = [
            'event_type'  => 'required|string|in:Wedding,Engagement,Birthday,Graduation,Anniversary,Corporate Event,Khmer Traditional',
            'template'    => 'required|string',
            'title'       => 'required|string|max:255',
            'event_date'  => 'required|date',
            'event_time'  => 'nullable|date_format:H:i',
            'venue'       => 'required|string|max:255',
            'google_map_link' => 'nullable|url',
            'story'       => 'nullable|string',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'music'       => 'nullable|mimes:mp3,wav,ogg|max:10240',
        ];
        
        // Add event-specific field validations
        if (in_array($eventType, ['Wedding', 'Engagement', 'Khmer Traditional'])) {
            $baseRules['groom_name'] = 'required|string|max:255';
            $baseRules['bride_name'] = 'required|string|max:255';
        } else if ($eventType === 'Birthday') {
            $baseRules['celebrant_name'] = 'required|string|max:255';
            $baseRules['age'] = 'nullable|integer|min:1|max:150';
        } else if ($eventType === 'Graduation') {
            $baseRules['graduate_name'] = 'required|string|max:255';
            $baseRules['school_name'] = 'required|string|max:255';
        } else if ($eventType === 'Corporate Event') {
            $baseRules['company_name'] = 'required|string|max:255';
            $baseRules['event_host'] = 'nullable|string|max:255';
        } else if ($eventType === 'Anniversary') {
            $baseRules['couple_names'] = 'required|string|max:255';
        }
        
        $request->validate($baseRules);

        $musicName = null;
        if ($request->hasFile('music')) {
            $musicName = time() . '.' . $request->music->extension();
            $request->music->move(public_path('uploads'), $musicName);
        }

        $imageName = null;
        if ($request->hasFile('cover_image')) {
            $imageName = time() . '.' . $request->cover_image->extension();
            $request->cover_image->move(public_path('uploads'), $imageName);
        }

        // Map event-specific fields to groom_name and bride_name
        $groomName = '';
        $brideName = '';
        $slugBase = '';
        
        if (in_array($eventType, ['Wedding', 'Engagement', 'Khmer Traditional'])) {
            $groomName = $request->groom_name;
            $brideName = $request->bride_name;
            $slugBase = $groomName . '-' . $brideName;
        } else if ($eventType === 'Birthday') {
            $groomName = $request->celebrant_name;
            $brideName = $request->age ?? '';
            $slugBase = $groomName . '-birthday';
        } else if ($eventType === 'Graduation') {
            $groomName = $request->graduate_name;
            $brideName = $request->school_name;
            $slugBase = $groomName . '-graduation';
        } else if ($eventType === 'Corporate Event') {
            $groomName = $request->company_name;
            $brideName = $request->event_host ?? '';
            $slugBase = $groomName . '-event';
        } else if ($eventType === 'Anniversary') {
            $groomName = $request->couple_names;
            $brideName = '';
            $slugBase = $groomName . '-anniversary';
        }

        $invitation = Invitation::create([
            'user_id' => Auth::id(),
            'slug' => Str::slug($slugBase . '-' . rand(100, 999)),
            'event_type'    => $eventType,
            'template'      => $request->template,
            'title'         => $request->title,
            'groom_name'    => $groomName,
            'bride_name'    => $brideName,
            'event_date'    => $request->event_date,
            'event_time'    => $request->event_time,
            'venue'         => $request->venue,
            'google_map_link' => $request->google_map_link,
            'story'         => $request->story,
            'theme'         => 'default',
            'primary_color' => '#667eea',
            'music'         => $musicName,
            'cover_image'   => $imageName,
        ]);

        return response()->json([
            'success' => true,
            'slug' => $invitation->slug
        ]);
    }

    public function show(Invitation $invitation)
    {
        $this->authorizeInvitation($invitation);

        return view(
            'dashboard.invitations.show',
            compact('invitation')
        );
    }

    public function edit(Invitation $invitation)
    {
        $this->authorizeInvitation($invitation);

        return view(
            'dashboard.invitations.edit',
            compact('invitation')
        );
    }

    public function update(
        Request $request,
        Invitation $invitation
    ) {
        $this->authorizeInvitation($invitation);

        $request->validate([
            'title' => 'required',
            'groom_name' => 'required',
            'bride_name' => 'required',
            'event_date' => 'required',
            'event_time' => 'nullable',
            'venue' => 'required',
            'google_map_link' => 'nullable|url',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:5120',
            'music' => 'nullable|mimes:mp3,wav,ogg|max:10240',
        ]);

        if ($request->hasFile('cover_image')) {
            $imageName = time() . '.' . $request->cover_image->extension();
            $request->cover_image->move(public_path('uploads'), $imageName);
            $invitation->cover_image = $imageName;
        }

        if ($request->hasFile('music')) {
            $musicName = time() . '.' . $request->music->extension();
            $request->music->move(public_path('uploads'), $musicName);
            $invitation->music = $musicName;
        }

        $invitation->update([
            'title' => $request->title,
            'groom_name' => $request->groom_name,
            'bride_name' => $request->bride_name,
            'event_date' => $request->event_date,
            'event_time' => $request->event_time,
            'venue' => $request->venue,
            'google_map_link' => $request->google_map_link,
            'story' => $request->story,
            'theme' => $request->theme,
            'primary_color' => $request->primary_color,
        ]);

        return redirect()
            ->route('invitations.index')
            ->with('success', 'Invitation updated successfully!');
    }

    public function destroy(
        Invitation $invitation
    ) {
        $this->authorizeInvitation($invitation);

        $invitation->delete();

        return back()->with(
            'success',
            'Invitation deleted'
        );
    }

    private function authorizeInvitation(
        Invitation $invitation
    ) {
        if (
            $invitation->user_id != Auth::id()
        ) {
            abort(403);
        }
    }
}
