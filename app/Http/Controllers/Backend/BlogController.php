<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Blog;
use Illuminate\Support\Facades\File;

class BlogController extends Controller
{
    // সব ব্লগ দেখানোর পেজ
    public function index()
    {
        $blogs = Blog::latest()->get();
        return view('backend.blog.blogs', compact('blogs'));
    }

    // নতুন ব্লগ অ্যাড করার পেজ
    public function create()
    {
        return view('backend.blog.add');
    }

    // ব্লগ ডাটাবেসে সেভ করা (Multiple Images)
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'images' => 'required|array', // array হতে হবে
            'images.*' => 'image|mimes:jpeg,png,jpg,webp' // ভেতরের সব ফাইল ইমেজ হতে হবে
        ]);

        $imageNames = []; // ছবিগুলোর নাম রাখার জন্য খালি array

        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $imageName = uniqid() . '_' . time() . '.' . $image->extension();
                $image->move(public_path('uploads/blog/'), $imageName);
                $imageNames[] = $imageName; // array তে নাম পুশ করা
            }
        }

        Blog::create([
            'title' => $request->title,
            'description' => $request->description,
            'images' => $imageNames // সরাসরি array দিয়ে দিচ্ছি, মডেল json করে নেবে
        ]);

        return redirect()->route('admin.blog.index')->with('success', 'Blog added successfully!');
    }

    // ব্লগের বিস্তারিত ভিউ পেজ
    public function show($id)
    {
        $blog = Blog::findOrFail($id);
        return view('backend.blog.view', compact('blog'));
    }

    // ব্লগ এডিট করার পেজ
    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        return view('backend.blog.update', compact('blog'));
    }

        // ব্লগ আপডেট করা (Multiple Images & Delete Logic)
        public function update(Request $request, $id)
        {
            $blog = Blog::findOrFail($id);

            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'images' => 'nullable|array',
                'images.*' => 'image|mimes:jpeg,png,jpg,webp'
            ]);

            // ডাটাবেস থেকে বর্তমান ছবিগুলো নেওয়া
            $currentImages = is_string($blog->images) ? json_decode($blog->images, true) : ($blog->images ?? []);

            // যদি ফর্মে কোনো ছবিতে ক্রস ক্লিক করা হয়ে থাকে, সেটা ডিলিট করা
            if ($request->has('removed_images')) {
                foreach ($request->removed_images as $removedImage) {
                    $imagePath = public_path('uploads/blog/' . $removedImage);
                    if (\Illuminate\Support\Facades\File::exists($imagePath)) {
                        \Illuminate\Support\Facades\File::delete($imagePath);
                    }
                    
                    $currentImages = array_filter($currentImages, function($img) use ($removedImage) {
                        return $img !== $removedImage;
                    });
                }
            }

            // ইনডেক্স ঠিক করা
            $currentImages = array_values($currentImages);

            // নতুন ছবি আপলোড
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $image) {
                    $imageName = uniqid() . '_' . time() . '.' . $image->extension();
                    $image->move(public_path('uploads/blog/'), $imageName);
                    $currentImages[] = $imageName;
                }
            }

            $blog->update([
                'title' => $request->title,
                'description' => $request->description,
                'images' => empty($currentImages) ? null : $currentImages
            ]);

            return redirect()->route('admin.blog.index')->with('success', 'Blog updated successfully!');
        }


    // ব্লগ ডিলিট করা
    public function destroy($id)
    {
        $blog = Blog::findOrFail($id);

        // ফোল্ডার থেকে সব ছবি ডিলিট করা
        if (!empty($blog->images)) {
            foreach ($blog->images as $image) {
                $imagePath = public_path('uploads/blog/' . $image);
                if (File::exists($imagePath)) {
                    File::delete($imagePath);
                }
            }
        }

        $blog->delete();

        return redirect()->back()->with('success', 'Blog deleted completely!');
    }
}