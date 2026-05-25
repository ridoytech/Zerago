<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Location;

class LocationController extends Controller
{
    // লোকেশন লিস্ট পেজ
    public function index()
    {
        $locations = Location::latest()->get();
        return view('backend.location.location', compact('locations'));
    }

    // লোকেশন অ্যাড পেজ
    public function create()
    {
        return view('backend.location.add');
    }

    // ডাটা সেভ করা
    public function store(Request $request)
    {
        $request->validate([
            'city_name' => 'required|string|max:255',
            'branch_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'map_link' => 'required|url',
            'address' => 'required|string',
            'description' => 'required|string',
        ]);

        Location::create($request->all());

        return redirect()->route('admin.location.index')->with('success', 'Location added successfully!');
    }

    // লোকেশন বিস্তারিত ভিউ
    public function show($id)
    {
        $location = Location::findOrFail($id);
        return view('backend.location.view', compact('location'));
    }

    // এডিট পেজ
    public function edit($id)
    {
        $location = Location::findOrFail($id);
        return view('backend.location.update', compact('location'));
    }

    // আপডেট লজিক
    public function update(Request $request, $id)
    {
        $location = Location::findOrFail($id);

        $request->validate([
            'city_name' => 'required|string|max:255',
            'branch_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'map_link' => 'required|url',
            'address' => 'required|string',
            'description' => 'required|string',
        ]);

        $location->update($request->all());

        return redirect()->route('admin.location.index')->with('success', 'Location updated successfully!');
    }

    // ডিলিট লজিক
    public function destroy($id)
    {
        $location = Location::findOrFail($id);
        $location->delete();

        return redirect()->route('admin.location.index')->with('success', 'Location deleted successfully!');
    }
}