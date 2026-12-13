<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminAuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if ($request->session()->get('is_admin')) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login');
    }

    /** FR-ADM-01: password dari .env (ADMIN_PASSWORD). */
    public function login(Request $request)
    {
        $data = $request->validate(['password' => ['required', 'string']]);

        if (! hash_equals((string) config('esqa.admin_password'), $data['password'])) {
            return back()->withErrors(['password' => 'Password admin salah.']);
        }

        $request->session()->regenerate();
        $request->session()->put('is_admin', true);

        return redirect()->route('admin.dashboard')->with('success', 'Berhasil masuk sebagai admin.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('is_admin');
        $request->session()->regenerateToken();

        return redirect()->route('admin.login')->with('success', 'Kamu sudah keluar dari panel admin.');
    }
}
