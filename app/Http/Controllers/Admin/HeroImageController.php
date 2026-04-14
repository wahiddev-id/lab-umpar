<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HeroImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroImageController extends Controller
{
    public function index()
    {
        $heroImages = HeroImage::orderBy('position')->orderBy('sort_order')->get();
        return view('admin.hero-images.index', compact('heroImages'));
    }

    public function create()
    {
        $positions = HeroImage::positionLabels();
        return view('admin.hero-images.create', compact('positions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:3072',
            'position' => 'required|in:1,2,3',
        ]);

        $data = $request->only(['title', 'position']);
        $data['image'] = $request->file('image')->store('hero-images', 'public');
        $data['is_active'] = $request->has('is_active');

        HeroImage::create($data);

        return redirect()->route('admin.hero-images.index')->with('success', 'Gambar hero berhasil ditambahkan');
    }

    public function edit(HeroImage $heroImage)
    {
        $positions = HeroImage::positionLabels();
        return view('admin.hero-images.edit', compact('heroImage', 'positions'));
    }

    public function update(Request $request, HeroImage $heroImage)
    {
        $request->validate([
            'title' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:3072',
            'position' => 'required|in:1,2,3',
        ]);

        $data = $request->only(['title', 'position']);
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('image')) {
            if ($heroImage->image) {
                Storage::disk('public')->delete($heroImage->image);
            }
            $data['image'] = $request->file('image')->store('hero-images', 'public');
        }

        $heroImage->update($data);

        return redirect()->route('admin.hero-images.index')->with('success', 'Gambar hero berhasil diperbarui');
    }

    public function destroy(HeroImage $heroImage)
    {
        if ($heroImage->image) {
            Storage::disk('public')->delete($heroImage->image);
        }
        $heroImage->delete();

        return redirect()->route('admin.hero-images.index')->with('success', 'Gambar hero berhasil dihapus');
    }
}
