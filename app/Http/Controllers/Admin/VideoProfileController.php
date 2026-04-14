<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VideoProfile;
use Illuminate\Http\Request;

class VideoProfileController extends Controller
{
    public function index()
    {
        $videos = VideoProfile::latest()->get();
        return view('admin.video-profiles.index', compact('videos'));
    }

    public function create()
    {
        return view('admin.video-profiles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'url' => 'required|url',
        ]);

        $data = $request->all();
        
        // Handle active state
        if ($request->has('is_active')) {
            // Deactivate all other videos if this one is active
            VideoProfile::where('is_active', true)->update(['is_active' => false]);
            $data['is_active'] = true;
        } else {
            $data['is_active'] = false;
        }

        VideoProfile::create($data);

        return redirect()->route('admin.video-profiles.index')->with('success', 'Video profil berhasil ditambahkan');
    }

    public function edit(VideoProfile $videoProfile)
    {
        return view('admin.video-profiles.edit', compact('videoProfile'));
    }

    public function update(Request $request, VideoProfile $videoProfile)
    {
        $request->validate([
            'title' => 'required',
            'url' => 'required|url',
        ]);

        $data = $request->all();

        if ($request->has('is_active')) {
             // Deactivate all other videos
             VideoProfile::where('id', '!=', $videoProfile->id)->update(['is_active' => false]);
             $data['is_active'] = true;
        } else {
            // Ensure at least one video is active, or handle as needed. 
            // For now let's allow disabling.
            $data['is_active'] = false;
        }

        $videoProfile->update($data);

        return redirect()->route('admin.video-profiles.index')->with('success', 'Video profil berhasil diperbarui');
    }

    public function destroy(VideoProfile $videoProfile)
    {
        $videoProfile->delete();

        return redirect()->route('admin.video-profiles.index')->with('success', 'Video profil berhasil dihapus');
    }
}
