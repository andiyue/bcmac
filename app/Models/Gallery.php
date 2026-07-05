<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Gallery extends Model
{
    protected $fillable = [
        'title',
        'week_start_date',
        'week_end_date',
    ];

    public function images()
    {
        return $this->hasMany(GalleryImage::class);
    }
}
