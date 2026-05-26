<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [

        'invitation_id',
        'image'
    ];

    public function invitation()
    {
        return $this->belongsTo(
            Invitation::class
        );
    }
}