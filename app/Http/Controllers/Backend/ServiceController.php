<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;
use Illuminate\Support\Facades\File;

class ServiceController extends Controller
{
    // ১. সার্ভিসের লিস্ট দেখানো
    public function index()
    {
        $services = Service::latest()->get();
        return view('backend.services.service', compact('services'));
    }

    // ২. নতুন সার্ভিস এড করার ফর্ম
    public function create()
    {
        return view('backend.services.add');
    }

    // ৩. ডাটাবেসে সেভ করা (JSON মেকানিজম)
    public function store(Request $request)
    {
        $request->validate([
            'service_name' => 'required|string|max:255',
            'main_image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'sections' => 'nullable|array',
        ]);

        // মেইন ইমেজ আপলোড
        $mainImageName = 'main_' . time() . '.' . $request->main_image->extension();
        $request->main_image->move(public_path('uploads/services'), $mainImageName);

        // এক্সট্রা সেকশনগুলোর ডাটা জমানোর জন্য খালি Array
        $extraDetailsArray = [];

        if ($request->has('sections')) {
            foreach ($request->sections as $key => $section) {
                $extraImageName = null;
                
                // এক্সট্রা সেকশনে নতুন ছবি থাকলে আপলোড
                if (isset($section['image'])) {
                    $extraImageName = 'extra_' . time() . '_' . $key . '.' . $section['image']->extension();
                    $section['image']->move(public_path('uploads/services/details'), $extraImageName);
                }

                // ডাটায় কিছু থাকলে Array-তে পুশ করা
                if (!empty($section['title']) || !empty($section['description']) || $extraImageName) {
                    $extraDetailsArray[] = [
                        'title' => $section['title'] ?? null,
                        'description' => $section['description'] ?? null,
                        'image' => $extraImageName,
                    ];
                }
            }
        }

        Service::create([
            'service_name' => $request->service_name,
            'service_description' => $request->service_description,
            'image' => $mainImageName,
            'extra_details' => $extraDetailsArray, // লারাভেল এটাকে অটোমেটিক JSON বানিয়ে নেবে
        ]);

        return redirect()->route('admin.services')->with('success', 'Service created successfully!');
    }

    // ৪. এডিট ফর্ম দেখানো
    public function edit($id)
    {
        $service = Service::findOrFail($id);
        return view('backend.services.update', compact('service'));
    }

    // ৫. আপডেট করা
    public function update(Request $request, $id)
    {
        $service = Service::findOrFail($id);

        $request->validate([
            'service_name' => 'required|string|max:255',
            'sections' => 'nullable|array',
        ]);

        // মেইন ইমেজ আপডেট
        if ($request->hasFile('main_image')) {
            $oldMainImagePath = public_path('uploads/services/' . $service->image);
            if (File::exists($oldMainImagePath)) File::delete($oldMainImagePath);

            $mainImageName = 'main_' . time() . '.' . $request->main_image->extension();
            $request->main_image->move(public_path('uploads/services'), $mainImageName);
            $service->image = $mainImageName;
        }

        // এক্সট্রা সেকশন আপডেট (পুরোনো JSON ডাটা ওভাররাইট করা)
        $extraDetailsArray = [];

        if ($request->has('sections')) {
            foreach ($request->sections as $key => $section) {
                $extraImageName = $section['old_image'] ?? null; // ফর্ম থেকে পুরোনো ইমেজের নাম আসলে সেটা ধরে রাখা
                
                // যদি নতুন ছবি দেয়, তাহলে সেটা আপলোড হবে (পুরোনোটা ডিলিট করার লজিক চাইলে এখানে অ্যাড করা যায়)
                if (isset($section['image'])) {
                    $extraImageName = 'extra_' . time() . '_' . $key . '.' . $section['image']->extension();
                    $section['image']->move(public_path('uploads/services/details'), $extraImageName);
                }

                if (!empty($section['title']) || !empty($section['description']) || $extraImageName) {
                    $extraDetailsArray[] = [
                        'title' => $section['title'] ?? null,
                        'description' => $section['description'] ?? null,
                        'image' => $extraImageName,
                    ];
                }
            }
        }

        $service->update([
            'service_name' => $request->service_name,
            'service_description' => $request->service_description,
            'image' => $service->image,
            'extra_details' => $extraDetailsArray,
        ]);

        return redirect()->route('admin.services')->with('success', 'Service updated successfully!');
    }

    // ৬. ভিউ করা
    public function show($id)
    {
        $service = Service::findOrFail($id);
        return view('backend.services.view', compact('service'));
    }

    // ৭. সম্পূর্ণ সার্ভিস এবং তার সব ছবি ডিলিট করা
    public function destroy($id)
    {
        $service = Service::findOrFail($id);

        // ১. মেইন ছবি ফোল্ডার থেকে ডিলিট
        $mainImagePath = public_path('uploads/services/' . $service->image);
        if (File::exists($mainImagePath)) {
            File::delete($mainImagePath);
        }

        // ২. JSON ডাটার ভেতরের এক্সট্রা ছবিগুলো লুপ চালিয়ে ডিলিট
        if (is_array($service->extra_details)) {
            foreach ($service->extra_details as $detail) {
                if (!empty($detail['image'])) {
                    $extraImagePath = public_path('uploads/services/details/' . $detail['image']);
                    if (File::exists($extraImagePath)) {
                        File::delete($extraImagePath);
                    }
                }
            }
        }

        // ৩. ডাটাবেস থেকে রেকর্ড ডিলিট
        $service->delete();

        return redirect()->back()->with('success', 'Service completely deleted!');
    }
}