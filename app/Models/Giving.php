<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Giving extends Model
{
    protected $table = 'giving';
    
    protected $fillable = [
        'title',
        'type',
        'account_name',
        'account_number',
        'qr_code',
        'instructions',
        'is_active',
        'order',
    ];
}
