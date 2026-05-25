<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class SettingsController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        return view('backend.settings.settings', compact('user'));
    }

    public function update(Request $request)
    {
        $user = User::find(Auth::id());

        // ভ্যালিডেশন
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'new_password' => 'nullable|string|min:6|confirmed',
        ]);

        // ১. ইমেজ আপলোড (সরাসরি চেঞ্জ)
        if ($request->hasFile('image')) {
            if ($user->image && $user->image !== 'default.png' && file_exists(public_path('uploads/admin/' . $user->image))) {
                unlink(public_path('uploads/admin/' . $user->image));
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/admin'), $imageName);
            $user->image = $imageName;
        }

        // ২. নতুন পাসওয়ার্ড (ইনপুট দিলে চেঞ্জ হবে, না দিলে আগেরটাই থাকবে)
        if ($request->filled('new_password')) {
            $user->password = Hash::make($request->new_password);
        }

        // ৩. নাম ও ইমেইল আপডেট
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return back()->with('success', 'Profile settings updated successfully!');
    }
}