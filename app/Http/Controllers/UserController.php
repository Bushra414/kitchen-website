<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{
    /**
     * Show the application login form.
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin() 
                ? redirect()->route('admin.dashboard') 
                : redirect()->route('account');
        }
        return view('auth.login');
    }

    /**
     * Handle user authentication request.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);

        // Support login by either username or email (username takes priority)
        $loginField = filter_var($credentials['username'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $attemptCredentials = [
            $loginField => $credentials['username'],
            'password'  => $credentials['password'],
        ];

        if (Auth::attempt($attemptCredentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            $locale = $user->preferred_locale;
            if (!$locale || !in_array($locale, ['ar', 'en'])) {
                $locale = session('locale', $request->cookie('app_locale', 'ar'));
                $user->update(['preferred_locale' => $locale]);
            }

            session(['locale' => $locale]);
            \Illuminate\Support\Facades\Cookie::queue('app_locale', $locale, 60 * 24 * 365);
            app()->setLocale($locale);

            if ($user->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'));
            }

            $accountRoute = $locale === 'en' ? 'account.en' : 'account';
            return redirect()->intended(route($accountRoute));
        }

        return back()->withErrors([
            'username' => app()->getLocale() === 'ar'
                ? 'اسم المستخدم أو كلمة المرور غير صحيحة.'
                : 'The provided credentials do not match our records.',
        ])->onlyInput('username');
    }

    /**
     * Show the application registration form.
     */
    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('account');
        }
        return view('auth.register');
    }

    /**
     * Handle user registration request.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'username' => 'required|string|min:3|max:50|alpha_dash|unique:users,username',
            'email'    => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone'    => 'nullable|string|max:30',
            'address'  => 'nullable|string|max:500',
            'city'     => 'nullable|string|max:100',
        ]);

        $currentLocale = app()->getLocale();
        $preferredLocale = in_array($currentLocale, ['ar', 'en']) ? $currentLocale : 'ar';

        $user = User::create([
            'name'             => $validated['name'],
            'username'         => strtolower($validated['username']),
            'email'            => strtolower($validated['email']),
            'password'         => Hash::make($validated['password']),
            'phone'            => $validated['phone'] ?? null,
            'address'          => $validated['address'] ?? null,
            'city'             => $validated['city'] ?? null,
            'preferred_locale' => $preferredLocale,
        ]);

        // Assign Spatie Customer Role
        $customerRole = Role::firstOrCreate(['name' => 'customer']);
        $user->assignRole($customerRole);

        Auth::login($user);
        $request->session()->regenerate();
        session(['locale' => $preferredLocale]);
        \Illuminate\Support\Facades\Cookie::queue('app_locale', $preferredLocale, 60 * 24 * 365);
        app()->setLocale($preferredLocale);

        // Flag this as a brand-new user so the navbar nudge dot can appear exactly once
        $request->session()->put('new_user_registered', true);

        // Notify admins about new customer registration
        try {
            app(\App\Services\FcmService::class)->sendToAdmins(
                "✦ New Customer Registration",
                "{$user->name} (@{$user->username}) just registered a new account.",
                [
                    'type'     => 'new_customer',
                    'user_id'  => (string) $user->id,
                    'username' => $user->username,
                    'email'    => $user->email,
                ],
                asset('favicon.ico'),
                route('admin.dashboard')
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("FCM Registration notification dispatch failed: " . $e->getMessage());
        }

        return redirect()->route('login')->with(
            'success', 
            app()->getLocale() === 'ar' 
                ? 'تم إنشاء الحساب بنجاح! مرحبًا بك في شركة عباده' 
                : 'Account created successfully! Welcome to Ebadah Company'
        );
    }

    /**
     * Handle user logout request.
     */
    public function logout(Request $request)
    {
        $currentLocale = session('locale', $request->cookie('app_locale', app()->getLocale()));
        $request->session()->forget('cart');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Preserve chosen language across logout
        if (in_array($currentLocale, ['ar', 'en'])) {
            session(['locale' => $currentLocale]);
            \Illuminate\Support\Facades\Cookie::queue('app_locale', $currentLocale, 60 * 24 * 365);
            app()->setLocale($currentLocale);
        }

        $homeRoute = $currentLocale === 'en' ? 'home.en' : 'home';
        return redirect()->route($homeRoute)
            ->with('success', $currentLocale === 'ar' ? 'تم تسجيل الخروج بنجاح.' : 'You have been signed out.')
            ->with('clear_client_cart', true);
    }
}

