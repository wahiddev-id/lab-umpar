<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Laboratory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LaboratoryController extends Controller
{
    public function index()
    {
        $laboratories = Laboratory::all();
        return view('admin.laboratories.index', compact('laboratories'));
    }

    public function create()
    {
        return view('admin.laboratories.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('laboratories', 'public');
        }

        Laboratory::create($data);

        return redirect()->route('admin.laboratories.index')->with('success', 'Laboratorium berhasil ditambahkan');
    }

    public function edit(Laboratory $laboratory)
    {
        return view('admin.laboratories.edit', compact('laboratory'));
    }

    public function update(Request $request, Laboratory $laboratory)
    {
        $request->validate([
            'name' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('image')) {
            if ($laboratory->image) {
                Storage::disk('public')->delete($laboratory->image);
            }
            $data['image'] = $request->file('image')->store('laboratories', 'public');
        }

        $laboratory->update($data);

        return redirect()->route('admin.laboratories.index')->with('success', 'Laboratorium berhasil diperbarui');
    }

    public function destroy(Laboratory $laboratory)
    {
        if ($laboratory->image) {
            Storage::disk('public')->delete($laboratory->image);
        }
        $laboratory->delete();

        return redirect()->route('admin.laboratories.index')->with('success', 'Laboratorium berhasil dihapus');
    }
}
