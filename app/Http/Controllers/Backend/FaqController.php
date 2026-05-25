<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Faq;

class FaqController extends Controller
{
    // সব FAQ লিস্ট দেখা এবং একই পেজে ফর্ম রাখা
    public function index()
    {
        $faqs = Faq::latest()->get();
        return view('backend.FAQ.faq', compact('faqs'));
    }

    // নতুন FAQ সেভ করা
    public function store(Request $request)
    {
        $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);

        Faq::create($request->all());
        return redirect()->back()->with('success', 'FAQ added successfully!');
    }

    // আপডেট করা
    public function update(Request $request, $id)
    {
        $faq = Faq::findOrFail($id);
        $request->validate([
            'question' => 'required|string',
            'answer' => 'required|string',
        ]);

        $faq->update($request->all());
        return redirect()->back()->with('success', 'FAQ updated successfully!');
    }

    // ডিলিট করা
    public function destroy($id)
    {
        Faq::findOrFail($id)->delete();
        return redirect()->back()->with('success', 'FAQ deleted successfully!');
    }
}