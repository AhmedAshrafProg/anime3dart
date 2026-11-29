<?php

namespace App\Http\Controllers;

use App\Models\Artwork;

class HomeController extends Controller
{
    public function index()
    {
        $artworks = Artwork::latest()->take(5)->get();
        return view('home', compact('artworks'));
    }
}
