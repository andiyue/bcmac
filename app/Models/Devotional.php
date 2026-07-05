<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Devotional extends Model
{
    protected $fillable = [
        'title',
        'scripture',
        'message',
        'reflection',
        'author',
        'devotional_date',
        'image',
        'is_featured',
        'verse_image', // ✅ Add this
    ];
}
