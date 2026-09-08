<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return Auth::user()->hasRole('admin') ? redirect()->route('admin.dashboard') : redirect()->route('account');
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
            
            if (Auth::user()->hasRole('admin')) {
                return redirect()->intended(route('admin.dashboard'));
            }
            return redirect()->intended(route('account'));
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('account');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
            'address' => $validated['address'] ?? null,
            'city' => $validated['city'] ?? null,
        ]);

        // Assign Spatie Customer Role
        $customerRole = Role::firstOrCreate(['name' => 'customer']);
        $user->assignRole($customerRole);

        Auth::login($user);

        // Notify admins about new customer registration
        try {
            app(\App\Services\FcmService::class)->sendToAdmins(
                "✦ New Customer Registration",
                "{$user->name} ({$user->email}) just registered a new account.",
                [
                    'type' => 'new_customer',
                    'user_id' => (string) $user->id,
                    'email' => $user->email,
                ],
                asset('favicon.ico'),
                route('admin.dashboard')
            );
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::warning("FCM Registration notification dispatch failed: " . $e->getMessage());
        }

        return redirect()->route('account')->with('success', app()->getLocale() === 'ar' ? 'تم إنشاء الحساب بنجاح! مرحبًا بك في شركة عباده' : 'Account created successfully! Welcome to Ebadah Company');
    }

    public function logout(Request $request)
    {
        $request->session()->forget('cart');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home')->with('success', 'You have been signed out.')->with('clear_client_cart', true);
    }

    public function account()
    {
        $user = Auth::user();
        $orders = Order::with('items.product')->where('user_id', $user->id)->latest()->get();
        $userReviews = \App\Models\ProductReview::where('user_id', $user->id)->get()->keyBy('product_id');
        return view('auth.account', compact('user', 'orders', 'userReviews'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
        ]);

        $user->update($validated);

        return back()->with('success', 'Profile information updated successfully.');
    }
}
