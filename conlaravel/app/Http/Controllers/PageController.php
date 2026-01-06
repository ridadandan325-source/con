<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        $title = "Home Page";
        $message = "Welcome to Laravel Controllers";

        return view('home', compact('title', 'message'));
    }

    public function about()
    {
        $title = "About Page";
        $message = "This is the About page";

        return view('about', compact('title', 'message'));
    }

    public function contact()
    {
        $title = "Contact Page";
        $message = "This is the Contact page";

        return view('contact', compact('title', 'message'));
    }
}
