<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $parent = Auth::guard('parent')->user()->load('school');
        $student  = $parent->students()->where('is_active', true)->with(['results.subject', 'results.term', 'feeRecords'])->first();
        $term     = \App\Models\Term::where('school_id', $parent->school_id)->where('is_active', true)->first();
        $announcement = \App\Models\Announcement::where('school_id', $parent->school_id)->latest()->first();

        $results  = $student?->results()->where('term_id', $term?->id)->with('subject')->get();
        $feeRecord = $student?->feeRecords()->where('term_id', $term?->id)->first();

        return view('parent.dashboard', compact('parent', 'student', 'term', 'results', 'feeRecord', 'announcement'));
    }
}
