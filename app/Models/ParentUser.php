<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ParentUser extends Authenticatable
{
    protected $table = 'parent_users';
    protected $fillable = ['school_id', 'name', 'phone', 'pin'];
    protected $hidden = ['pin', 'remember_token'];

    public function getAuthIdentifierName(): string
    {
        return 'phone';
    }

    public function getAuthPassword(): string
    {
        return $this->pin;
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(
            Student::class,
            'parent_student',
            'parent_user_id',
            'student_id'
        );
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
