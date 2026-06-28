<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Admin extends Authenticatable
{
    protected $fillable = ['school_id', 'name', 'email', 'password'];
    protected $hidden = ['password', 'remember_token'];

    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
