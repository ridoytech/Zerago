<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Gallery;
use Illuminate\Support\Facades\File;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Gallery::latest()->get(); 
        return view('backend.gallery.main.mainGallery', compact('galleries'));
    } 
     
    // নতুন মাল্টিপল ইমেজ সেভ করা
    public function store(Request $request)
    {
        $request->validate([
            'images' => 'required|array',
            'images.*' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            'title' => 'nullable|string|max:255'
        ]);

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = uniqid() . '_' . time() . '.' . $image->extension();
                $image->move(public_path('uploads/gallery/main'), $imageName);

                Gallery::create([
                    'title' => $request->title,
                    'image' => $imageName
                ]);
            }
        }

        return redirect()->back()->with('success', 'Images added to gallery successfully!');
    }

    // আপডেট করা (টাইটেল বা ইমেজ চেঞ্জ)
    public function update(Request $request, $id)
    {
        $gallery = Gallery::findOrFail($id);

        $request->validate([
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'title' => 'nullable|string|max:255'
        ]);

        if ($request->hasFile('image')) {
            $oldImagePath = public_path('uploads/gallery/main/' . $gallery->image);
            if (File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }

            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/gallery/main'), $imageName);
            $gallery->image = $imageName;
        }

        $gallery->update([
            'title' => $request->title,
            'image' => $gallery->image
        ]);

        return redirect()->back()->with('success', 'Gallery item updated successfully!');
    }

    // গ্যালারি থেকে ডিলিট করা
    public function destroy($id)
    {
        $gallery = Gallery::findOrFail($id);

        $imagePath = public_path('uploads/gallery/main/' . $gallery->image);
        if (File::exists($imagePath)) {
            File::delete($imagePath);
        }

        $gallery->delete();

        return redirect()->back()->with('success', 'Image deleted from gallery!');
    }
}