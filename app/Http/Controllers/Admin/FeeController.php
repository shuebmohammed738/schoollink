<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FeeRecord;
use App\Models\Student;
use App\Models\Term;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FeeController extends Controller
{
    public function index()
    {
        $schoolId = Auth::guard('web')->user()->school_id;
        $students = Student::where('school_id', $schoolId)
            ->where('is_active', true)
            ->with(['feeRecords' => fn($q) => $q->with('term')])
            ->get();

        return view('admin.fees.index', compact('students'));
    }

    public function create()
    {
        $schoolId = Auth::guard('web')->user()->school_id;
        $students = Student::where('school_id', $schoolId)->where('is_active', true)->get();
        $terms    = Term::where('school_id', $schoolId)->orderBy('year', 'desc')->get();

        return view('admin.fees.create', compact('students', 'terms'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id'  => ['required', 'exists:students,id'],
            'term_id'     => ['required', 'exists:terms,id'],
            'total_fees'  => ['required', 'numeric', 'min:0'],
            'amount_paid' => ['required', 'numeric', 'min:0'],
        ]);

        FeeRecord::updateOrCreate(
            [
                'student_id' => $data['student_id'],
                'term_id'    => $data['term_id'],
            ],
            [
                'total_fees'   => $data['total_fees'],
                'amount_paid'  => $data['amount_paid'],
                'payment_date' => now(),
            ]
        );

        return redirect()->route('admin.fees.index')
            ->with('success', 'Fee record saved successfully.');
    }
}
