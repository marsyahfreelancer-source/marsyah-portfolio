<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SettingsController extends Controller
{
    public function edit(Request $r)
    {
        return view('admin.settings', ['user' => $r->user()]);
    }

    public function updateAccount(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $r->user()->id,
        ]);
        $r->user()->forceFill($d)->save();
        return back()->with('ok', 'Akun diperbarui. Email baru dipakai untuk login dan reset password.');
    }

    public function updatePassword(Request $r)
    {
        $d = $r->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ]);
        $r->user()->forceFill(['password' => Hash::make($d['password'])])->save();
        return back()->with('ok', 'Password diganti.');
    }
}
