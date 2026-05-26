<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;
use App\Models\Invitation;
use Illuminate\Support\Facades\Auth;

class GalleryController extends Controller
{
    public function index($id)
    {
        $invitation = Invitation::with(
            'galleries'
        )->findOrFail($id);

        // Authorize user
        if ($invitation->user_id != Auth::id()) {
            abort(403);
        }

        return view(
            'dashboard.gallery.index',
            compact('invitation')
        );
    }

    public function store(
        Request $request,
        $id
    )
    {
        $invitation = Invitation::findOrFail($id);

        // Authorize user
        if ($invitation->user_id != Auth::id()) {
            abort(403);
        }

        $request->validate([
            'images' => 'required|array',
            'images.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        foreach($request->file('images') as $image){
            $imageName = time() . rand(1, 9999) . '.' . $image->extension();

            $image->move(
                public_path('uploads'),
                $imageName
            );

            Gallery::create([
                'invitation_id' => $id,
                'image' => $imageName
            ]);
        }

        return back()->with(
            'success',
            'Gallery uploaded successfully!'
        );
    }

    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);
        $invitation = $gallery->invitation;

        // Authorize user
        if ($invitation->user_id != Auth::id()) {
            abort(403);
        }

        // Delete file if exists
        if (file_exists(public_path('uploads/' . $gallery->image))) {
            unlink(public_path('uploads/' . $gallery->image));
        }

        $gallery->delete();

        return back()->with(
            'success',
            'Image deleted successfully!'
        );
    }
}
