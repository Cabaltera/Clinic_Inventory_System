<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Handle user registration
     */
    public function register(Request $request)
    {
        try {
            $validated = $request->validate([
                'first_name' => 'required|string|max:255',
                'last_name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users',
                'password' => 'required|string|min:8|confirmed',
                'role' => 'required|in:admin,pharmacist,medical_staff,inventory_staff',
            ]);

            $user = User::create([
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
            ]);

            Auth::login($user);

            // Redirect directly to role-specific dashboard
            return match ($user->role) {
                'admin' => redirect()->route('admindashboard'),
                'pharmacist' => redirect()->route('pharmacistdashboard'),
                'medical_staff' => redirect()->route('medicalstaff'),
                'inventory_staff' => redirect()->route('inventorystaff'),
                default => redirect('/'),
            };
        } catch (\Exception $e) {
            return redirect()->back()->withErrors(['error' => $e->getMessage()])->withInput();
        }
    }

    /**
     * Handle user login
     */
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
            'role' => 'required|in:admin,pharmacist,medical_staff,inventory_staff',
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (!$user || !Hash::check($validated['password'], $user->password)) {
            return back()->withErrors(['email' => 'Invalid credentials.'])->withInput();
        }

        if ($user->role !== $validated['role']) {
            return back()->withErrors(['role' => 'Role does not match user account.'])->withInput();
        }

        Auth::login($user);

        // Redirect directly to role-specific dashboard
        return match ($user->role) {
            'admin' => redirect()->route('admindashboard'),
            'pharmacist' => redirect()->route('pharmacistdashboard'),
            'medical_staff' => redirect()->route('medicalstaff'),
            'inventory_staff' => redirect()->route('inventorystaff'),
            default => redirect('/'),
        };
    }

    /**
     * Redirect to appropriate dashboard based on user role
     */
    public function dashboard()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect('/');
        }

        return match ($user->role) {
            'admin' => view('admindashboard.admindashboard'),
            'pharmacist' => view('pharmacistdashboard.pharmacistdashboard'),
            'medical_staff' => view('medicalstaffdashboard.medicalstaff'),
            'inventory_staff' => view('inventorystaffdashboard.inventorystaff'),
            default => redirect('/'),
        };
    }

    /**
     * Handle user logout
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}

