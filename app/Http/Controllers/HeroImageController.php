<?php

namespace App\Http\Controllers;

use App\Models\HeroImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroImageController extends Controller
{
    public function index()
    {
        $images = HeroImage::latest()->get();
        return view('admin.hero_images.index', compact('images'));
    }

    public function create()
    {
        return view('admin.hero_images.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'image' => 'required|image|max:2048',
            'title' => 'nullable|string',
            'subtitle' => 'nullable|string',
        ]);

        $path = $request->file('image')->store('hero', 'public');

        HeroImage::create([
            'path' => $path,
            'title' => $request->title,
            'subtitle' => $request->subtitle,
        ]);

        return redirect()->route('hero-images.index')->with('success', 'Gambar berhasil ditambahkan.');
    }

    public function destroy(HeroImage $heroImage)
    {
        Storage::disk('public')->delete($heroImage->path);
        $heroImage->delete();

        return back()->with('success', 'Gambar berhasil dihapus.');
    }
}
