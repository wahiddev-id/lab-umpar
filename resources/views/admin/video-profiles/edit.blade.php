@extends('layouts.admin')

@section('title', 'Edit Video Profil')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-edit"></i>
            Edit Video Profil
        </h3>
        <a href="{{ route('admin.video-profiles.index') }}" class="btn btn-sm btn-nav">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>
    <div class="card-body" style="padding: 2rem;">
        <form action="{{ route('admin.video-profiles.update', $videoProfile->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div style="margin-bottom: 1.5rem;">
                <label class="block text-gray-700 text-sm font-bold mb-2">Judul Video</label>
                <input type="text" name="title" value="{{ $videoProfile->title }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-teal-500" required>
            </div>

            <div style="margin-bottom: 1.5rem;">
                <label class="block text-gray-700 text-sm font-bold mb-2">URL YouTube</label>
                <input type="url" name="url" value="{{ $videoProfile->url }}" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-teal-500" required>
            </div>

            <div style="margin-bottom: 2rem;">
                <label class="inline-flex items-center">
                    <input type="checkbox" name="is_active" value="1" {{ $videoProfile->is_active ? 'checked' : '' }} class="form-checkbox h-5 w-5 text-teal-600 rounded">
                    <span class="ml-2 text-gray-700">Set sebagai video utama (Aktif)</span>
                </label>
            </div>

            <div class="flex justify-end gap-3">
                <button type="submit" class="px-6 py-2 bg-teal-600 text-white font-bold rounded-lg hover:bg-teal-700 transition" style="background-color: #0d9488; color: white;">
                    Update
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
