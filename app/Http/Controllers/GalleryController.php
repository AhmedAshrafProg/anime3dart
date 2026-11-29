<?php

namespace App\Http\Controllers;

use App\Models\Artwork;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $categories = ['Anime', 'Cartoon', 'Hardsurface'];
        $query = Artwork::query()->latest();

        if ($request->filled('category') && in_array($request->category, $categories, true)) {
            $query->where('category', $request->category);
        }

        if ($request->filled('q')) {
            $query->where('title', 'like', '%' . str_replace(['%', '_'], '', $request->q) . '%');
        }

        $artworks = $query->paginate(12)->withQueryString();
        return view('gallery.index', compact('artworks', 'categories'));
    }
}
