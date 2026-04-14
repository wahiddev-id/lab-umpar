@extends('layouts.admin')

@section('title', 'Manajemen Video Profil')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fab fa-youtube"></i>
            Daftar Video Profil
        </h3>
        <a href="{{ route('admin.video-profiles.create') }}" class="btn btn-sm btn-nav">
            <i class="fas fa-plus"></i> Tambah Video
        </a>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success m-3" style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: 0.5rem;">
                {{ session('success') }}
            </div>
        @endif
        
        <div class="table-container">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>URL</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($videos as $video)
                    <tr>
                        <td>
                            <span class="font-bold">{{ $video->title }}</span>
                        </td>
                        <td>
                            <a href="{{ $video->url }}" target="_blank" class="text-teal-600 hover:underline">{{ Str::limit($video->url, 50) }}</a>
                        </td>
                        <td>
                            @if($video->is_active)
                                <span class="bg-teal-100 text-teal-800 text-xs font-semibold mr-2 px-2.5 py-0.5 rounded">Aktif</span>
                            @else
                                <span class="bg-gray-100 text-gray-800 text-xs font-semibold mr-2 px-2.5 py-0.5 rounded">Tidak Aktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex gap-2">
                                <a href="{{ route('admin.video-profiles.edit', $video->id) }}" class="btn btn-sm" style="background: #f0f9ff; color: #0284c7; padding: 0.5rem; border-radius: 0.25rem;">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.video-profiles.destroy', $video->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus?');" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm" style="background: #fef2f2; color: #dc2626; padding: 0.5rem; border-radius: 0.25rem;">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="empty-state">
                            <div class="empty-icon">
                                <i class="fas fa-video-slash"></i>
                            </div>
                            <p>Belum ada data video profil</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
