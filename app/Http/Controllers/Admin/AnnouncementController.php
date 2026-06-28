<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body'  => ['required', 'string'],
        ]);

        $data['school_id'] = Auth::guard('web')->user()->school_id;
        $data['send_sms']  = false; // Phase 2

        Announcement::create($data);

        return back()->with('success', 'Announcement posted!');
    }
}
