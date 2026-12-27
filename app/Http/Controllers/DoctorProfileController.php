<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class DoctorProfileController extends Controller
{
    public function index()
    {
        $doctor = Auth::user();
        return view('doctor.profile', compact('doctor'));
    }

    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $doctor = Auth::user();
        $file = $request->file('photo');
        $filename = $doctor->id . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/avatars'), $filename);

        $doctor->update(['avatar' => '/uploads/avatars/' . $filename]);

        return back()->with('success', 'Profile photo updated.');
    }

    public function updateInfo(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:150',
            'email' => 'required|email|max:150|unique:users,email,' . Auth::id() . ',_id',
            'phone' => 'nullable|string|max:30',
            'emergency_contact_name' => 'nullable|string|max:120',
            'emergency_contact_phone' => 'nullable|string|max:30',
        ]);

        $parts = explode(' ', trim($validated['name']), 2);

        Auth::user()->update([
            'first_name' => $parts[0],
            'last_name' => $parts[1] ?? '',
            'email' => $validated['email'],
            'phone_number' => $validated['phone'] ?? null,
            'emergency_contact_name' => $validated['emergency_contact_name'] ?? null,
            'emergency_contact_phone' => $validated['emergency_contact_phone'] ?? null,
        ]);

        return back()->with('success', 'Personal & contact information saved.');
    }

    public function updateBio(Request $request)
    {
        $validated = $request->validate([
            'bio' => 'nullable|string|max:1000',
            'sub_specialties' => 'nullable|string|max:500',
        ]);

        $tags = collect(explode(',', $validated['sub_specialties'] ?? ''))
            ->map(fn ($tag) => trim($tag))
            ->filter()
            ->values()
            ->all();

        Auth::user()->update([
            'bio' => $validated['bio'],
            'sub_specialties' => $tags,
        ]);

        return back()->with('success', 'Bio & sub-specialty updated.');
    }

    public function updateSecurity(Request $request)
    {
        $doctor = Auth::user();

        if ($request->has('toggle_2fa')) {
            $doctor->update(['two_factor_enabled' => $request->boolean('two_factor_enabled')]);
            return back()->with('success', 'Two-factor authentication setting updated.');
        }

        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        $doctor->update([
            'password_hash' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Password changed successfully.');
    }
}
