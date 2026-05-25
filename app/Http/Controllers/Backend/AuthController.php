<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // লগইন পেজ দেখানো
    public function showLogin()
    {
        // যদি অ্যাডমিন অলরেডি লগইন থাকে, তবে তাকে ড্যাশবোর্ডে পাঠিয়ে দেবে
        if (Auth::check()) {
            return redirect()->route('admin.dashboard'); // আপনার মেইন ড্যাশবোর্ড বা ব্লগ ইনডেক্স রাউটের নাম দিন
        }
        return view('backend.auth.login');
    }

    // লগইন রিকোয়েস্ট হ্যান্ডেল করা
    public function login(Request $request)
    {
        // ইনপুট ভ্যালিডেশন
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        // রিমেম্বার মি (Remember Me) চেক বক্সের জন্য লজিক
        $remember = $request->has('remember');

        // লারাভেলের ডিফল্ট অথেন্টিকেশন দিয়ে চেক করা
        if (Auth::attempt($credentials, $remember)) {
            // সেশন রি-জেনারেট করা (সিকিউরিটির জন্য)
            $request->session()->regenerate();

            return redirect()->route('admin.dashboard')->with('success', 'Welcome back, Admin!');
        }

        // লগইন ফেইল হলে এরর মেসেজ সহ ফেরত পাঠানো
        return redirect()->back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->withInput($request->only('email'));
    }

    // লগআউট করা
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Logged out successfully!');
    }
}