<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\BeforeAfter;
use Illuminate\Support\Facades\File;

class BeforeAfterController extends Controller
{
    // মেইন পেজ লোড 
    public function index(Request $request)
    {
        $galleries = BeforeAfter::latest()->get();
        return view('backend.gallery.afterBefore.afterBefore', compact('galleries'));
    }

    // নতুন Before & After ডাটা সেভ
    public function store(Request $request)
    {
        $request->validate([
            'before_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'after_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'title' => 'nullable|string|max:255'
        ]);

        // Before Image Upload
        $beforeName = 'before_' . uniqid() . '_' . time() . '.' . $request->before_image->extension();
        $request->before_image->move(public_path('uploads/gallery/after_before/'), $beforeName);

        // After Image Upload
        $afterName = 'after_' . uniqid() . '_' . time() . '.' . $request->after_image->extension();
        $request->after_image->move(public_path('uploads/gallery/after_before/'), $afterName);

        BeforeAfter::create([
            'title' => $request->title,
            'before_image' => $beforeName,
            'after_image' => $afterName
        ]);

        return redirect()->back()->with('success', 'Before & After images added successfully!');
    }

    // ডাটা আপডেট করা
    public function update(Request $request, $id)
    {
        $gallery = BeforeAfter::findOrFail($id);

        $request->validate([
            'before_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'after_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'title' => 'nullable|string|max:255'
        ]);

        // যদি নতুন Before Image দেয়
        if ($request->hasFile('before_image')) {
            $oldBeforePath = public_path('uploads/gallery/after_before/' . $gallery->before_image);
            if (File::exists($oldBeforePath)) File::delete($oldBeforePath);

            $beforeName = 'before_' . uniqid() . '_' . time() . '.' . $request->before_image->extension();
            $request->before_image->move(public_path('uploads/gallery/after_before/'), $beforeName);
            $gallery->before_image = $beforeName;
        }

        // যদি নতুন After Image দেয়
        if ($request->hasFile('after_image')) {
            $oldAfterPath = public_path('uploads/gallery/after_before/' . $gallery->after_image);
            if (File::exists($oldAfterPath)) File::delete($oldAfterPath);

            $afterName = 'after_' . uniqid() . '_' . time() . '.' . $request->after_image->extension();
            $request->after_image->move(public_path('uploads/gallery/after_before/'), $afterName);
            $gallery->after_image = $afterName;
        }

        $gallery->update([
            'title' => $request->title,
            'before_image' => $gallery->before_image,
            'after_image' => $gallery->after_image
        ]);

        return redirect()->back()->with('success', 'Gallery item updated successfully!');
    }

    // ডিলিট করা
    public function destroy($id)
    {
        $gallery = BeforeAfter::findOrFail($id);

        // স্টোরেজ থেকে ২টি ছবিই ডিলিট করা
        $beforePath = public_path('uploads/gallery/after_before/' . $gallery->before_image);
        $afterPath = public_path('uploads/gallery/after_before/' . $gallery->after_image);

        if (File::exists($beforePath)) File::delete($beforePath);
        if (File::exists($afterPath)) File::delete($afterPath);

        $gallery->delete();

        return redirect()->back()->with('success', 'Item deleted completely!');
    }
}