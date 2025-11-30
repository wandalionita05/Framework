<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    // Halaman utama
    public function index()
    {
        return view('home');
    }

    // Halaman About
    public function about()
    {
        return view('about');
    }
}
