<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|min:3|max:60',
            'email' => 'required|email|unique:users',
            'phone_country' => 'required|string|max:10',
            'phone' => ['required', 'string', 'min:7', 'max:20', 'regex:/^[0-9]+$/'],
            'password' => 'required|min:6|confirmed',
        ]);

        $localPhone = preg_replace('/\D+/', '', $data['phone']) ?? '';
        $fullPhone = trim($data['phone_country'] . ' ' . $localPhone);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $fullPhone,
            'password' => Hash::make($data['password']),
            'role' => 'patient',
        ]);

        session(['user_id' => $user->id, 'role' => 'patient']);

        return redirect('/patient/dashboard')->with('success', 'Account created, and you are logged in as patient.');
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $data['email'])->first();

        if (!$user || !Hash::check($data['password'], $user->password)) {
            return back()->with('error', 'Invalid credentials.');
        }

        session(['user_id' => $user->id, 'role' => $user->role]);

        if ($user->role === 'admin') {
            return redirect('/admin/dashboard')->with('success', 'Logged in as admin.');
        }

        return redirect('/patient/dashboard')->with('success', 'Logged in successfully as patient.');
    }

    public function guestLogin(Request $request)
    {
        session(['user_id' => null, 'role' => 'guest']);
        return redirect('/treatments')->with('success', 'You are now browsing as a guest. Please provide your name and email when booking.');
    }

    public function logout(Request $request)
    {
        $request->session()->forget(['user_id', 'role']);
        $request->session()->flush();

        return redirect('/')->with('success', 'You have been logged out.');
    }
}
