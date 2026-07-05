<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ministry extends Model
{
    protected $fillable = [
        'name',
        'description',
        'image',
        'ministry_head',
        'contact_email',
        'schedule',
        'order',
        'is_active',
    ];
}
