<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showPortal(string $portal = 'customer')
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user()->role);
        }

        if (!in_array($portal, ['admin', 'doctor', 'customer'])) {
            $portal = 'customer';
        }

        return view('landing', compact('portal'));
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $user->update(['failed_login_attempts' => 0, 'locked_until' => null]);
            $request->session()->regenerate();

            return $this->redirectByRole($user->role);
        }

        $user = User::where('email', $credentials['email'])->first();
        if ($user) {
            $user->increment('failed_login_attempts');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'portal' => ['nullable', 'in:admin,doctor,customer'],
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'phone_number' => ['nullable', 'string', 'max:20'],
            'specialization' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'min:6', 'confirmed'],
        ]);

        $role = $data['portal'] ?? 'customer';

        $user = User::create([
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'email' => $data['email'],
            'phone_number' => $data['phone_number'] ?? null,
            'password_hash' => Hash::make($data['password']),
            'role' => $role,
            'account_status' => 'active',
            'failed_login_attempts' => 0,
            'must_change_password' => false,
        ]);

        if ($role === 'doctor') {
            Doctor::firstOrCreate(
                ['email' => $data['email']],
                [
                    'first_name' => $data['first_name'],
                    'last_name' => $data['last_name'],
                    'specialization' => $data['specialization'] ?? 'General Practice',
                    'phone_num' => $data['phone_number'] ?? null,
                    'doctors_status' => 'active',
                    'doctors_calendar' => ['leave_dates' => []],
                ]
            );
        }

        Auth::login($user);
        $request->session()->regenerate();

        return $this->redirectByRole($role);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing');
    }

    private function redirectByRole(?string $role)
    {
        return match ($role) {
            'admin', 'staff' => redirect()->route('staff.index'),
            'doctor' => redirect()->route('doctor.dashboard'),
            default => redirect()->route('appointments.index'),
        };
    }
}
