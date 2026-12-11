<?php

namespace App\Http\Controllers;

use App\TouristProfile;
use App\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            return redirect()->intended($user->dashboardRoute())
                ->with('success', 'Welcome back, ' . $user->full_name . '.');
        }

        return back()
            ->withErrors(['email' => 'Invalid email or password. Please verify your credentials.'])
            ->withInput($request->only('email'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'full_name' => 'required|string|max:120',
            'email' => 'required|email|max:150|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'nullable|in:tourist,vendor',
            'contact_number' => 'nullable|string|max:40',
            'address' => 'nullable|string|max:191',
        ]);

        $role = $data['role'] ?? 'tourist';

        $user = User::create([
            'full_name' => $data['full_name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $role,
        ]);

        if ($role === 'tourist') {
            TouristProfile::create([
                'user_id' => $user->user_id,
                'contact_number' => $data['contact_number'] ?? null,
                'address' => $data['address'] ?? null,
            ]);
        }

        Auth::login($user);

        return redirect($user->dashboardRoute())
            ->with('success', 'Account created successfully. Welcome to EcoLoop Tourism.');
    }

    public function demoLogin(string $role)
    {
        $map = [
            'tourist' => 'tourist@tourism.test',
            'admin_lgu' => 'lgu@tourism.test',
            'destination_manager' => 'manager@tourism.test',
            'vendor' => 'vendor@tourism.test',
            'safety_personnel' => 'safety@tourism.test',
        ];

        if (!isset($map[$role])) {
            return redirect()->route('login')->with('error', 'Unknown demo role selected.');
        }

        $user = User::where('email', $map[$role])->first();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Demo user not found. Run database seeder first.');
        }

        Auth::login($user);
        request()->session()->regenerate();

        return redirect($user->dashboardRoute())
            ->with('success', 'Signed in as ' . $user->full_name . ' (' . $user->role_label . ').');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'You have been signed out.');
    }
}
