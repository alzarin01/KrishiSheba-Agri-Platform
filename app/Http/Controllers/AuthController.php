<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();

            $welcomeMsg = app()->getLocale() === 'bn' 
                ? "স্বাগতম, {$user->name}!" 
                : "Welcome back, {$user->name}!";

            return $this->redirectBasedOnRole($user)->with('success', $welcomeMsg);
        }

        return back()->withErrors([
            'email' => app()->getLocale() === 'bn'
                ? 'ইমেইল বা পাসওয়ার্ড ভুল হয়েছে।'
                : 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:farmer,buyer,expert',
            'phone' => 'required|string|max:20',
            'nid' => 'nullable|string|max:30',
            'district' => 'required|string|max:100',
            'address' => 'nullable|string|max:500',
            'expert_title' => 'nullable|string|max:150',
            'expert_organization' => 'nullable|string|max:150',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('profile_photo')) {
            $photoPath = $request->file('profile_photo')->store('profiles', 'public');
        }

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'phone' => $validated['phone'],
            'nid' => $validated['nid'] ?? null,
            'district' => $validated['district'],
            'address' => $validated['address'] ?? null,
            'expert_title' => $validated['expert_title'] ?? null,
            'expert_organization' => $validated['expert_organization'] ?? null,
            'profile_photo' => $photoPath,
            'is_verified' => true,
        ]);

        Auth::login($user);

        $welcomeMsg = app()->getLocale() === 'bn' 
            ? 'আপনার নিবন্ধন সফল হয়েছে! কৃষিসেবা প্ল্যাটফর্মে স্বাগতম।' 
            : 'Registration successful! Welcome to KrishiSheba.';

        return $this->redirectBasedOnRole($user)->with('success', $welcomeMsg);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $msg = app()->getLocale() === 'bn' ? 'সফলভাবে লগআউট হয়েছে।' : 'You have been logged out.';
        return redirect()->route('home')->with('info', $msg);
    }

    public function profile()
    {
        return view('auth.profile', ['user' => Auth::user()]);
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'district' => 'required|string|max:100',
            'address' => 'nullable|string|max:500',
            'expert_title' => 'nullable|string|max:150',
            'expert_organization' => 'nullable|string|max:150',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'current_password' => 'nullable|string',
            'new_password' => 'nullable|string|min:6|confirmed',
        ]);

        if ($request->filled('new_password')) {
            if (!Hash::check($request->current_password, $user->password)) {
                return back()->withErrors(['current_password' => 'Current password is incorrect.']);
            }
            $user->password = Hash::make($validated['new_password']);
        }

        if ($request->hasFile('profile_photo')) {
            $user->profile_photo = $request->file('profile_photo')->store('profiles', 'public');
        }

        $user->name = $validated['name'];
        $user->phone = $validated['phone'];
        $user->district = $validated['district'];
        $user->address = $validated['address'] ?? $user->address;

        if ($user->isExpert()) {
            $user->expert_title = $validated['expert_title'] ?? $user->expert_title;
            $user->expert_organization = $validated['expert_organization'] ?? $user->expert_organization;
        }

        $user->save();

        $msg = app()->getLocale() === 'bn' ? 'প্রোফাইল সফলভাবে আপডেট করা হয়েছে।' : 'Profile updated successfully.';
        return back()->with('success', $msg);
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function processForgotPassword(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
            'phone' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'email.exists' => app()->getLocale() === 'bn' 
                ? 'এই ইমেইল ঠিকানায় কোনো অ্যাকাউন্ট খুঁজে পাওয়া যায়নি।' 
                : 'No account found with this email address.',
        ]);

        $user = User::where('email', $validated['email'])
                    ->where('phone', $validated['phone'])
                    ->first();

        if (!$user) {
            return back()->withErrors([
                'phone' => app()->getLocale() === 'bn'
                    ? 'প্রদত্ত ফোন নম্বরটি এই ইমেইল অ্যাকাউন্টের সাথে মেলে না।'
                    : 'The phone number does not match this account.',
            ])->withInput();
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        $successMsg = app()->getLocale() === 'bn'
            ? 'পাসওয়ার্ড সফলভাবে পরিবর্তন করা হয়েছে! নতুন পাসওয়ার্ড দিয়ে লগইন করুন।'
            : 'Password successfully reset! Please login with your new password.';

        return redirect()->route('login')->with('success', $successMsg);
    }

    public function redirectBasedOnRole(User $user)
    {
        return match ($user->role) {
            'farmer' => redirect()->route('farmer.dashboard'),
            'buyer' => redirect()->route('buyer.dashboard'),
            'expert' => redirect()->route('expert.dashboard'),
            'admin' => redirect()->route('admin.dashboard'),
            default => redirect()->route('home'),
        };
    }
}
