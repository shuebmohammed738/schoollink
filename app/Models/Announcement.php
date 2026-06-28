<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = ['school_id', 'title', 'body', 'send_sms'];
    protected $casts = ['send_sms' => 'boolean'];
}
