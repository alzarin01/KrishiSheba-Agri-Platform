<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use App\Models\CartItem;
use App\Notifications\PlatformNotification;
use App\Services\Notifier;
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

        $guestSessionId = $request->session()->getId();

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            $user = Auth::user();
            CartItem::claimGuestCart($guestSessionId, $user->id);

            $welcomeMsg = app()->getLocale() === 'bn' 
                ? "স্বাগতম, {$user->name}!" 
                : "Welcome back, {$user->name}!";

            return redirect()->intended($this->redirectBasedOnRole($user)->getTargetUrl())->with('success', $welcomeMsg);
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
            'nid' => ['required', 'regex:/^(\d{10}|\d{13}|\d{17})$/'],
            'district' => 'required|string|max:100',
            'address' => 'nullable|string|max:500',
            'expert_title' => 'nullable|string|max:150',
            'expert_organization' => 'nullable|string|max:150',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'nid.required' => app()->getLocale() === 'bn' ? 'জাতীয় পরিচয়পত্র নম্বর দিন।' : 'Please enter your National ID number.',
            'nid.regex' => app()->getLocale() === 'bn' ? 'NID ১০, ১৩ অথবা ১৭ সংখ্যার হতে হবে (ইংরেজি সংখ্যায়)।' : 'NID must be 10, 13 or 17 digits.',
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
            'nid' => $validated['nid'],
            'district' => $validated['district'],
            'address' => $validated['address'] ?? null,
            'expert_title' => $validated['expert_title'] ?? null,
            'expert_organization' => $validated['expert_organization'] ?? null,
            'profile_photo' => $photoPath,
            // Experts give paid advice, so an admin checks their credentials first.
            'is_verified' => $validated['role'] !== 'expert',
        ]);

        if ($user->isExpert()) {
            Notifier::admins(new PlatformNotification(
                'নতুন বিশেষজ্ঞ যাচাই প্রয়োজন', 'New expert needs verification',
                "{$user->name} ({$user->expert_organization}) বিশেষজ্ঞ হিসেবে নিবন্ধন করেছেন।",
                "{$user->name} ({$user->expert_organization}) registered as an expert.",
                route('admin.users', ['role' => 'expert'], false), 'fa-user-check',
            ));
        }

        $guestSessionId = $request->session()->getId();
        Auth::login($user);
        $request->session()->regenerate();
        CartItem::claimGuestCart($guestSessionId, $user->id);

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

    /**
     * Email a one-time reset link. The reply is the same whether or not the account exists.
     */
    public function sendResetLink(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        try {
            Password::sendResetLink($request->only('email'));
        } catch (\Throwable $e) {
            report($e);
        }

        return back()->with('success', app()->getLocale() === 'bn'
            ? 'এই ইমেইলে অ্যাকাউন্ট থাকলে পাসওয়ার্ড রিসেট লিংক পাঠানো হয়েছে।'
            : 'If an account exists for this email, a password reset link has been sent.');
    }

    public function showResetPassword(Request $request, string $token)
    {
        return view('auth.reset-password', ['token' => $token, 'email' => $request->query('email')]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill(['password' => $password, 'remember_token' => Str::random(60)])->save();
                event(new PasswordReset($user));
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return back()->withInput($request->only('email'))->withErrors(['email' => app()->getLocale() === 'bn'
                ? 'রিসেট লিংকটি সঠিক নয় অথবা মেয়াদ শেষ। নতুন লিংক নিন।'
                : 'This reset link is invalid or has expired. Please request a new one.']);
        }

        return redirect()->route('login')->with('success', app()->getLocale() === 'bn'
            ? 'পাসওয়ার্ড সফলভাবে পরিবর্তন করা হয়েছে! নতুন পাসওয়ার্ড দিয়ে লগইন করুন।'
            : 'Password successfully reset! Please login with your new password.');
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
