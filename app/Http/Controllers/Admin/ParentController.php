<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ParentUser;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ParentController extends Controller
{
    public function index()
    {
        $schoolId = Auth::guard('web')->user()->school_id;
        $parents  = ParentUser::where('school_id', $schoolId)->with('students')->get();

        return view('admin.parents.index', compact('parents'));
    }

    public function create()
    {
        return view('admin.parents.create');
    }

    public function store(Request $request)
    {
        $schoolId = Auth::guard('web')->user()->school_id;

        $data = $request->validate([
            'name'         => ['required', 'string', 'max:255'],
            'phone'        => ['required', 'string', 'unique:parent_users,phone'],
            'pin'          => ['required', 'digits:4'],
            'pin_confirm'  => ['required', 'same:pin'],
            'student_name' => ['required', 'string', 'max:255'],
            'student_class' => ['required', 'string', 'max:10'],
        ]);

        // Find or create the student
        $student = Student::firstOrCreate(
            [
                'school_id' => $schoolId,
                'name'      => $data['student_name'],
                'class'     => $data['student_class'],
            ],
            [
                'admission_no' => 'ADM' . strtoupper(uniqid()),
                'is_active'    => true,
            ]
        );

        $parent = ParentUser::create([
            'school_id' => $schoolId,
            'name'      => $data['name'],
            'phone'     => $data['phone'],
            'pin'       => Hash::make($data['pin']),
        ]);

        $parent->students()->attach($student->id);

        return redirect()->route('admin.parents.index')
            ->with('success', "Parent account created! They can log in with phone {$data['phone']} and their PIN.");
    }
}
