<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\Announcement;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $schoolId      = Auth::guard('web')->user()->school_id;
        $students      = Student::where('school_id', $schoolId)->where('is_active', true)->get();
        $announcements = Announcement::where('school_id', $schoolId)->latest()->take(5)->get();
        return view('admin.dashboard', compact('students', 'announcements'));
    }
}
