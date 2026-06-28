<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeeRecord extends Model
{
    protected $fillable = ['student_id', 'term_id', 'total_fees', 'amount_paid', 'payment_date'];
    protected $casts = ['total_fees' => 'decimal:2', 'amount_paid' => 'decimal:2'];

    public function getBalanceAttribute(): float
    {
        return $this->total_fees - $this->amount_paid;
    }

    public function term()
    {
        return $this->belongsTo(Term::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
