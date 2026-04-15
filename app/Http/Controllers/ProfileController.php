<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class ProfileController extends Controller
{
    public function edit()
    {
        $role = session('role');

        if ($role !== 'patient') {
            return redirect('/auth/login')->with('error', 'Only patients can access profile.');
        }

        $user = User::findOrFail(session('user_id'));

        $phoneCountry = '+1';
        $phoneLocal = $user->phone ?? '';

        if (!empty($user->phone) && preg_match('/^(\+\d{1,4})\s*(.*)$/', $user->phone, $matches)) {
            $phoneCountry = $matches[1];
            $phoneLocal = trim($matches[2]);
        }

        return view('patient.profile', compact('user', 'phoneCountry', 'phoneLocal'));
    }

    public function update(Request $request)
    {
        $role = session('role');

        if ($role !== 'patient') {
            return redirect('/auth/login')->with('error', 'Only patients can access profile.');
        }

        $user = User::findOrFail(session('user_id'));
        $action = $request->input('action', 'update_profile');

        if ($action === 'change_password') {
            return $this->changePassword($request, $user);
        }

        return $this->updateProfile($request, $user);
    }

    private function updateProfile(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3|max:100',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9]+$/'],
            'phone_country' => 'nullable|string|max:10',
            'medical_alerts' => 'nullable|string|max:500',
        ]);

        if (!empty($data['phone']) && !empty($data['phone_country'])) {
            $data['phone'] = $data['phone_country'] . ' ' . preg_replace('/\D+/', '', $data['phone']);
        }
        unset($data['phone_country']);

        $user->update($data);

        return redirect('/patient/profile')->with('success', 'Profile updated successfully.');
    }

    private function changePassword(Request $request, User $user)
    {
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Please enter your current password.',
            'new_password.required' => 'Please enter a new password.',
            'new_password.min' => 'New password must be at least 8 characters long.',
            'new_password.confirmed' => 'Password confirmation does not match.',
        ]);

        if (!Hash::check($request->input('current_password'), $user->password)) {
            return back()->with('error', 'Your current password is incorrect.');
        }

        $user->update([
            'password' => Hash::make($request->input('new_password'))
        ]);

        return redirect('/patient/profile')->with('success', 'Password changed successfully.');
    }
}
