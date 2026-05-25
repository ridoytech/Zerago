<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Video;

class VideoController extends Controller
{
    // ১. ভিডিওর লিস্ট দেখানো
    public function index()
    {
        $videos = Video::latest()->get();
        return view('backend.video.video', compact('videos'));
    }

    // ২. নতুন ভিডিও এড করার ফর্ম
    public function create()
    {
        return view('backend.video.create');
    }

    // ৩. নতুন ভিডিও সেভ করা
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'link' => 'required|url', // ইউটিউব বা অন্য ভিডিও লিঙ্ক
            'description' => 'nullable|string',
        ]);

        Video::create([
            'title' => $request->title,
            'link' => $request->link,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.video')->with('success', 'Video added successfully!');
    }

    // ৪. এডিট ফর্ম দেখানো
    public function edit($id)
    {
        $video = Video::findOrFail($id);
        return view('backend.video.edit', compact('video'));
    }

    // ৫. ভিডিও আপডেট করা
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'link' => 'required|url',
            'description' => 'nullable|string',
        ]);

        $video = Video::findOrFail($id);
        $video->update([
            'title' => $request->title,
            'link' => $request->link,
            'description' => $request->description,
        ]);

        return redirect()->route('admin.video')->with('success', 'Video updated successfully!');
    }

    // ৬. ভিডিও ডিলিট করা
    public function destroy($id)
    {
        $video = Video::findOrFail($id);
        $video->delete();

        return redirect()->back()->with('success', 'Video deleted successfully!');
    }
}