<?php

namespace App\Http\Controllers;

class PageController extends Controller
{
    public function home()    { return view('pages.home'); }
    public function about()   { return view('pages.about'); }
    public function goals()   { return view('pages.goals'); }
    public function privacy() { return view('pages.privacy'); }
    public function terms()   { return view('pages.terms'); }
}
