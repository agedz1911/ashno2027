<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Flyer extends Model
{
    
    protected $fillable = [
        'title',
        'image',
        'description',
        'is_active',
        'no_urut'
    ];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}
