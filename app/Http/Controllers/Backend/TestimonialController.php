<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WrittenTestimonial;
use Illuminate\Support\Facades\File;

class TestimonialController extends Controller
{
    // মেইন পেজ লোড
    public function index()
    {
        $testimonials = WrittenTestimonial::latest()->get();
        // আপনার ফোল্ডার স্ট্রাকচার অনুযায়ী ভিউ রিটার্ন পাথ আপডেট করা হলো
        return view('backend.testimonial.writtemTestimonial.testimonial', compact('testimonials'));
    }

    // ডাটা সেভ করা
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'description' => 'required|string',
            'profile' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $data = $request->except('profile');

        if ($request->hasFile('profile')) {
            $imageName = time() . '.' . $request->profile->extension();
            $request->profile->move(public_path('uploads/testimonials/'), $imageName);
            $data['profile'] = $imageName;
        }

        WrittenTestimonial::create($data);

        return redirect()->back()->with('success', 'Testimonial added successfully!');
    }

    // ডাটা আপডেট করা
    public function update(Request $request, $id)
    {
        $testimonial = WrittenTestimonial::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'designation' => 'nullable|string|max:255',
            'description' => 'required|string',
            'profile' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        $data = $request->except('profile');

        if ($request->hasFile('profile')) {
            $oldPath = public_path('uploads/testimonials/' . $testimonial->profile);
            if (File::exists($oldPath) && $testimonial->profile) {
                File::delete($oldPath);
            }

            $imageName = time() . '.' . $request->profile->extension();
            $request->profile->move(public_path('uploads/testimonials/'), $imageName);
            $data['profile'] = $imageName;
        }

        $testimonial->update($data);

        return redirect()->back()->with('success', 'Testimonial updated successfully!');
    }

    // ডাটা ডিলিট করা
    public function destroy($id)
    {
        $testimonial = WrittenTestimonial::findOrFail($id);

        $imagePath = public_path('uploads/testimonials/' . $testimonial->profile);
        if (File::exists($imagePath) && $testimonial->profile) {
            File::delete($imagePath);
        }

        $testimonial->delete();

        return redirect()->back()->with('success', 'Testimonial deleted completely!');
    }
}