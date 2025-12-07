<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StaticPageController extends Controller
{
    public function about()
    {
        return view('pages.static.about');
    }

    public function faq()
    {
        return view('pages.static.faq');
    }

    public function terms()
    {
        return view('pages.static.terms');
    }

    public function privacy()
    {
        return view('pages.static.privacy');
    }

    public function contact()
    {
        return view('pages.static.contact');
    }
}
