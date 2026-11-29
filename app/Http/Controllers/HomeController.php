<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the scratch card verification homepage.
     */
    public function index(): View
    {
        return view('homepage');
    }
}
