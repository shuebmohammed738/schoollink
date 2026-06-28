<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    protected $fillable = ['student_id', 'term_id', 'subject_id', 'marks', 'total_marks', 'grade'];

    public function subject()
    {
        return $this->belongsTo(Subject::class);
    }
    public function term()
    {
        return $this->belongsTo(Term::class);
    }
}
