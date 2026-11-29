<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artwork;

class DashboardController extends Controller
{
    public function index()
    {
        $totalArtworks = Artwork::count();
        $categoryCount = Artwork::query()->distinct('category')->count('category');
        $recentArtworks = Artwork::latest()->take(6)->get();

        return view('admin.dashboard', compact('totalArtworks', 'categoryCount', 'recentArtworks'));
    }
}
