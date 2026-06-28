<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\ParentUser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        $school = \App\Models\School::first();
        return view('auth.login', compact('school'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'phone' => ['required', 'string'],
            'pin'   => ['required', 'string'],
        ]);

        // TEMPORARY DEBUG - remove after fixing
        $parent = ParentUser::where('phone', $request->phone)->first();

        if (! $parent || ! Hash::check($request->pin, $parent->pin)) {
            return back()->withErrors(['phone' => 'Incorrect phone number or PIN.'])->withInput();
        }

        Auth::guard('parent')->login($parent);
        $request->session()->regenerate();

        return redirect()->intended('/dashboard');
    }

    public function logout(Request $request)
    {
        Auth::guard('parent')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }
}
