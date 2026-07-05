<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PrayerRequest extends Model
{
    protected $table = 'prayer_requests';
    
    protected $fillable = [
        'name',
        'email',
        'request',
        'is_anonymous',
        'is_approved',
    ];
}
