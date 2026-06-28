<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class School extends Model
{
    protected $fillable = ['name', 'slug', 'logo', 'primary_color', 'sms_credits'];

    public function admins(): HasMany
    {
        return $this->hasMany(Admin::class);
    }
    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }
    public function terms(): HasMany
    {
        return $this->hasMany(Term::class);
    }
    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class);
    }
}
