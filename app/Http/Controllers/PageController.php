<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home');
    }

    public function guide() { return view('pages.visitor-guide'); }
    public function about() { return view('pages.about'); }
    public function donation() { return view('pages.donation'); }
    public function gallery() { return view('pages.gallery'); }
    public function contact() { return view('pages.contact'); }
    public function privacy() { return view('pages.privacy', ['policyText' => config('penyu.privacy_approved') ? config('penyu.privacy_text.'.app()->getLocale()) : '']); }
    public function terms() { return view('pages.terms', ['policyText' => config('penyu.terms_approved') ? config('penyu.terms_text.'.app()->getLocale()) : '']); }
}
