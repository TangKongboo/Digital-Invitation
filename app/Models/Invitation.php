<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    //
    protected $fillable = [
        'user_id',
        'slug',
        'event_type',
        'title',
        'groom_name',
        'bride_name',
        'event_date',
        'event_time',
        'venue',
        'google_map_link',
        'story',
        'music',
        'cover_image',
        'theme',
        'primary_color',
        'template'
    ];
    public function rsvps()
    {
        return $this->hasMany(RSVP::class);
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }

    public function wishes()
    {
        return $this->hasMany(Wish::class);
    }

    public function views()
    {
        return $this->hasMany(InvitationView::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
