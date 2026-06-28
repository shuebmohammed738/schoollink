<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    protected $fillable = ['school_id', 'name', 'admission_no', 'class', 'stream', 'is_active'];
    protected $casts = ['is_active' => 'boolean'];

    public function results(): HasMany
    {
        return $this->hasMany(Result::class);
    }
    public function feeRecords(): HasMany
    {
        return $this->hasMany(FeeRecord::class);
    }
    public function school()
    {
        return $this->belongsTo(School::class);
    }
}
