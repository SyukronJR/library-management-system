<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class MemberAuthController extends Controller
{
    public function showLogin()
    {
        return view('member.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::guard('member')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('catalog.index'))->with('success', 'Selamat datang kembali.');
        }

        return back()->withErrors([
            'email' => 'Email atau password anggota tidak valid.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('member.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:members,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:500'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        do {
            $code = 'AGT-' . strtoupper(Str::random(6));
        } while (Member::where('member_code', $code)->exists());

        $member = Member::create([
            'member_code' => $code,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'password' => $data['password'],
            'status' => 'ACTIVE',
            'joined_at' => now()->toDateString(),
        ]);

        Auth::guard('member')->login($member);
        $request->session()->regenerate();

        return redirect()->route('catalog.index')->with('success', "Akun anggota dibuat ({$member->member_code}).");
    }

    public function logout(Request $request)
    {
        Auth::guard('member')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('catalog.index')->with('success', 'Anda telah keluar.');
    }
}