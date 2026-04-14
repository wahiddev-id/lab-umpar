<?php

namespace App\Http\Controllers\Instruktur;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        return view('instruktur.profile.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'avatar' => ['nullable', 'image', 'mimes:jpeg,png,jpg', 'max:5120'],
            'avatar_base64' => ['nullable', 'string'],
        ], [
            'avatar.image' => 'File harus berupa gambar.',
            'avatar.mimes' => 'Format gambar yang diperbolehkan hanya JPG, JPEG, dan PNG.',
            'avatar.max' => 'Ukuran file asli maksimal adalah 5MB.',
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        // 1. Process Cropped Image (Base64)
        if ($request->filled('avatar_base64')) {
            $base64_str = $request->input('avatar_base64');
            $image_parts = explode(";base64,", $base64_str);
            
            if (count($image_parts) >= 2) {
                $image_base64 = base64_decode($image_parts[1]);
                $filename = 'avatars/' . uniqid() . '.png';

                // Hapus avatar lama jika ada
                if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                    Storage::disk('public')->delete($user->avatar);
                }

                // Simpan avatar baru
                Storage::disk('public')->put($filename, $image_base64);
                $user->avatar = $filename;
                $user->save();

                return redirect()->back()->with('success', 'Foto profil berhasil diperbarui!');
            }
        }

        // 2. Fallback: Normal File Upload
        if ($request->hasFile('avatar')) {
            // Hapus avatar lama jika ada
            if ($user->avatar && Storage::disk('public')->exists($user->avatar)) {
                Storage::disk('public')->delete($user->avatar);
            }

            // Simpan avatar baru
            $path = $request->file('avatar')->store('avatars', 'public');
            $user->avatar = $path;
            $user->save();
            
            return redirect()->back()->with('success', 'Foto profil berhasil diperbarui!');
        }

        return redirect()->back()->with('error', 'Tidak ada foto yang dipilih atau disesuaikan.');
    }
}
