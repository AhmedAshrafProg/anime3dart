<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Artwork;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArtworkController extends Controller
{
    private array $categories = ['Anime', 'Cartoon', 'Hardsurface'];

    public function index()
    {
        $artworks = Artwork::latest()->paginate(15);
        return view('admin.artworks.index', compact('artworks'));
    }

    public function create()
    {
        $categories = $this->categories;
        return view('admin.artworks.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category' => ['required', 'in:Anime,Cartoon,Hardsurface'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $data['image_path'] = $request->file('image')->store('artworks', 'public');
        $data['is_featured'] = $request->boolean('is_featured');
        unset($data['image']);

        Artwork::create($data);

        return redirect()->route('admin.artworks.index')->with('success', 'Artwork uploaded successfully.');
    }

    public function edit(Artwork $artwork)
    {
        $categories = $this->categories;
        return view('admin.artworks.edit', compact('artwork', 'categories'));
    }

    public function update(Request $request, Artwork $artwork)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'category' => ['required', 'in:Anime,Cartoon,Hardsurface'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        if ($request->hasFile('image')) {
            Storage::disk('public')->delete($artwork->image_path);
            $data['image_path'] = $request->file('image')->store('artworks', 'public');
        }

        $data['is_featured'] = $request->boolean('is_featured');
        unset($data['image']);

        $artwork->update($data);

        return redirect()->route('admin.artworks.index')->with('success', 'Artwork updated successfully.');
    }

    public function destroy(Artwork $artwork)
    {
        Storage::disk('public')->delete($artwork->image_path);
        $artwork->delete();

        return redirect()->route('admin.artworks.index')->with('success', 'Artwork deleted.');
    }
}
