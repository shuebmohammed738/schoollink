<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Result;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Term;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ResultController extends Controller
{
    public function index()
    {
        $schoolId = Auth::guard('web')->user()->school_id;
        $students = Student::where('school_id', $schoolId)->where('is_active', true)->with('results')->get();

        return view('admin.results.index', compact('students'));
    }

    public function create()
    {
        $schoolId = Auth::guard('web')->user()->school_id;
        $students = Student::where('school_id', $schoolId)->where('is_active', true)->get();
        $terms    = Term::where('school_id', $schoolId)->orderBy('year', 'desc')->get();
        $subjects = Subject::where('school_id', $schoolId)->get();

        return view('admin.results.create', compact('students', 'terms', 'subjects'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'term_id'    => ['required', 'exists:terms,id'],
            'results'    => ['required', 'array'],
            'results.*.subject_name' => ['required', 'string'],
            'results.*.marks'        => ['required', 'integer', 'min:0', 'max:100'],
        ]);

        $schoolId = Auth::guard('web')->user()->school_id;

        foreach ($request->results as $row) {
            if (empty($row['subject_name']) || $row['marks'] === null) continue;

            // Find or create subject
            $subject = Subject::firstOrCreate([
                'school_id' => $schoolId,
                'name'      => $row['subject_name'],
                'class'     => Student::find($request->student_id)->class,
            ]);

            // Update or create result
            Result::updateOrCreate(
                [
                    'student_id' => $request->student_id,
                    'term_id'    => $request->term_id,
                    'subject_id' => $subject->id,
                ],
                [
                    'marks'       => $row['marks'],
                    'total_marks' => 100,
                    'grade'       => $this->calcGrade($row['marks']),
                ]
            );
        }

        return redirect()->route('admin.results.index')
            ->with('success', 'Results saved successfully.');
    }

    private function calcGrade(int $marks): string
    {
        return match (true) {
            $marks >= 80 => 'A',
            $marks >= 65 => 'B',
            $marks >= 50 => 'C',
            $marks >= 40 => 'D',
            default      => 'E',
        };
    }
}
