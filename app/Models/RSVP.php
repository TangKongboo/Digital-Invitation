<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RSVP extends Model
{
    protected $fillable = [
        'invitation_id',
        'guest_name',
        'phone',
        'attendance',
        'message',
        'number_of_guests'
    ];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }
}
