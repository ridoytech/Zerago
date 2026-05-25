<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    // আমাদের হোম পেজের ফাংশন
    public function index()
    {
        return view('frontend.index');
    }
    public function about()
    {
        return view('frontend.about');
    }
    public function service()
    {
        return view('frontend.residential-cleaning');
    }
    public function offices()
    {
        return view('frontend.offices');
    }
    public function faq()
    {
        return view('frontend.faq');
    }
    public function blog()
    {
        return view('frontend.blog');
    }
    public function contact()
    {
        return view('frontend.contact');
    }
    public function quote()
    {
        return view('frontend.quote');
    }
    public function blogDetails()
    {
        return view('frontend.blog-details');
    }
    public function officeDetails()
    {
        return view('frontend.officeDetails');
    }


}