@extends('layouts.admin')

@section('title', 'Gambar Hero')

@section('content')
<!-- Header Page -->
<div class="page-header-wrapper">
    <div class="page-header-bg"></div>
    <div class="page-header-content">
        <div class="page-title-section">
            <div class="page-title-icon">
                <i class="fas fa-images"></i>
            </div>
            <div class="page-title-text">
                <h1>Daftar Gambar Hero</h1>
                <p>Manajemen gambar carousel/hero pada halaman utama</p>
            </div>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('admin.hero-images.create') }}" class="btn-custom btn-primary-custom" style="min-height: 48px; min-width: 160px; justify-content: center; background: white; color: var(--primary-color);">
                <i class="fas fa-plus"></i>
                <span>Tambah Gambar</span>
            </a>
        </div>
    </div>
</div>

<div class="content-wrapper">
    @if(session('success'))
        <div class="alert alert-success m-0" style="background: #d1fae5; color: #065f46; padding: 1rem; border-radius: var(--radius-md); border: 1px solid #10b981;">
            <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
        </div>
    @endif



    {{-- Table Section --}}
    <div class="data-card">
        <div class="table-responsive">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="20%" class="text-center">Preview</th>
                        <th width="40%">Judul & Posisi</th>
                        <th width="15%" class="text-center">Status</th>
                        <th width="20%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($heroImages as $index => $img)
                    <tr class="table-row-animate" style="animation-delay: {{ $index * 0.05 }}s;">
                        <td class="text-center">
                            <span class="row-number">{{ $loop->iteration }}</span>
                        </td>
                        <td class="text-center">
                            <div style="display: flex; justify-content: center;">
                                @if($img->image)
                                    <div class="lab-image-container" style="width: 140px; height: 80px;">
                                        <img src="{{ Str::startsWith($img->image, ['http://', 'https://']) ? $img->image : asset('storage/' . $img->image) }}" alt="{{ $img->title }}" class="lab-image">
                                    </div>
                                @else
                                    <div class="lab-image-container empty-image" style="width: 140px; height: 80px;">
                                        <i class="far fa-image"></i>
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="text-left">
                            <div class="praktikum-info">
                                <strong class="praktikum-name" style="margin-bottom: 0.25rem;">{{ $img->title ?? '(Tanpa Judul)' }}</strong>
                                <div class="text-xs text-slate-500" style="color: var(--primary-color); font-size: 0.85rem; font-weight: 600;">
                                    <i class="fas fa-th-large mr-1"></i> {{ \App\Models\HeroImage::positionLabels()[$img->position] ?? '-' }}
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            @if($img->is_active)
                                <span class="badge" style="background: #d1fae5; color: #065f46; padding: 0.35rem 0.8rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 700;">Aktif</span>
                            @else
                                <span class="badge" style="background: #fee2e2; color: #991b1b; padding: 0.35rem 0.8rem; border-radius: 9999px; font-size: 0.75rem; font-weight: 700;">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="action-buttons" style="display: flex; justify-content: center; gap: 0.5rem;">
                                <a href="{{ route('admin.hero-images.edit', $img->id) }}" class="action-btn btn-edit" title="Edit Gambar">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.hero-images.destroy', $img->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus gambar ini?');" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="action-btn btn-delete" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5">
                            <div class="empty-table-state">
                                <div class="empty-icon-wrapper">
                                    <i class="far fa-images"></i>
                                </div>
                                <h4>Belum Ada Gambar Hero</h4>
                                <p>Silakan tambahkan gambar hero untuk ditampilkan di halaman utama.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* ========================================================
       PREMIUM ADMIN HERO IMAGES DESIGN (INDIGO THEME)
       ======================================================== */
    
    :root {
        --primary-color: #4f46e5;
        --primary-light: #6366f1;
        --primary-dark: #4338ca;
        --secondary-color: #f8fafc;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --border-color: #e2e8f0;
        --bg-body: #f1f5f9;
        
        --radius-sm: 8px;
        --radius-md: 12px;
        --radius-lg: 16px;
        --radius-xl: 24px;
        
        --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03);
    }
    
    .content-wrapper {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
        padding-bottom: 2rem;
    }
    
    /* Page Header */
    .page-header-wrapper {
        position: relative;
        border-radius: var(--radius-xl);
        background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-dark) 100%);
        padding: 2.5rem 2rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 10px 30px -5px rgba(79, 70, 229, 0.3);
        border: 1px solid var(--primary-dark);
        overflow: hidden;
    }
    
    .page-header-bg {
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        width: 50%;
        background: radial-gradient(circle at top right, rgba(255, 255, 255, 0.15) 0%, transparent 60%);
        pointer-events: none;
        z-index: 1;
    }

    .page-header-wrapper::after, .page-header-wrapper::before {
        content: '';
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }

    .page-header-wrapper::after {
        top: -50px; right: -50px; width: 250px; height: 250px;
        background: rgba(255, 255, 255, 0.05); border: 2px solid rgba(255, 255, 255, 0.1); z-index: 1;
    }

    .page-header-wrapper::before {
        bottom: -80px; right: 150px; width: 180px; height: 180px;
        background: rgba(255, 255, 255, 0.03); border: 1px dashed rgba(255, 255, 255, 0.1); z-index: 0;
    }
    
    .page-header-content {
        position: relative; z-index: 2; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1.5rem;
    }
    
    .page-title-section { display: flex; align-items: center; gap: 1.25rem; }
    
    .page-title-icon {
        width: 60px; height: 60px; background: rgba(255, 255, 255, 0.2); color: white;
        border-radius: var(--radius-lg); display: flex; align-items: center; justify-content: center;
        font-size: 1.8rem; backdrop-filter: blur(4px);
    }
    
    .page-title-text h1 { font-size: 1.6rem; font-weight: 800; color: white; margin: 0 0 0.25rem 0; }
    .page-title-text p { margin: 0; color: rgba(255, 255, 255, 0.9); font-size: 0.95rem; font-weight: 500; }
    
    /* Buttons */
    .btn-custom {
        display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.7rem 1.4rem;
        border-radius: var(--radius-md); font-size: 0.9rem; font-weight: 600; text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); border: none; cursor: pointer;
    }
    
    .btn-primary-custom { background: white; color: var(--primary-color); box-shadow: 0 4px 12px rgba(255, 255, 255, 0.2); }
    .btn-primary-custom:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(255, 255, 255, 0.3); color: var(--primary-dark); }
    
    /* Filter Card */
    .filter-card {
        background: white; border-radius: var(--radius-xl); padding: 1.5rem 2rem;
        box-shadow: var(--shadow-md); border: 1px solid var(--border-color);
    }
    
    .praktikum-total-card {
        background: var(--bg-body); border: 2px solid var(--border-color); padding: 0.85rem 1.5rem;
        border-radius: var(--radius-md); display: flex; align-items: center; gap: 1rem;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.02), 0 1px 3px rgba(0,0,0,0.04); height: 54px;
    }
    
    .praktikum-total-icon {
        width: 32px; height: 32px; background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
        color: var(--primary-dark); border-radius: 8px; display: flex; align-items: center; justify-content: center;
        font-size: 0.9rem; box-shadow: 0 2px 6px rgba(99, 102, 241, 0.2);
    }
    
    .praktikum-total-label {
        display: block; font-size: 0.65rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; margin-bottom: 0.2rem;
    }
    
    .praktikum-total-value { display: block; font-size: 1.1rem; font-weight: 800; color: var(--text-main); line-height: 1; }

    /* Table */
    .data-card {
        background: white; border-radius: var(--radius-xl); box-shadow: var(--shadow-md);
        border: 1px solid var(--border-color); overflow: hidden;
    }
    
    .table-responsive { width: 100%; overflow-x: auto; }
    
    .modern-table { width: 100%; border-collapse: separate; border-spacing: 0; }
    
    .modern-table th {
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); padding: 1.25rem 1.5rem;
        font-size: 0.8rem; font-weight: 800; color: var(--primary-dark); text-transform: uppercase;
        border-bottom: 2px solid var(--border-color); white-space: nowrap;
    }
    
    .modern-table td { padding: 1.25rem 1.5rem; vertical-align: middle; border-bottom: 1px solid #f1f5f9; transition: background-color 0.2s; }
    .modern-table tbody tr:hover td { background-color: #f8fafc; }
    
    @keyframes fadeInUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    .table-row-animate { animation: fadeInUp 0.4s ease forwards; opacity: 0; }
    
    .row-number {
        display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px;
        background: var(--bg-body); border-radius: 10px; font-size: 0.9rem; font-weight: 700; color: var(--text-muted);
    }
    
    .lab-image-container {
        border-radius: var(--radius-md); overflow: hidden; border: 2px solid #e0e7ff; background: white;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05); display: flex; align-items: center; justify-content: center;
    }
    .lab-image { width: 100%; height: 100%; object-fit: cover; }
    .empty-image { background: #f1f5f9; border-color: #e2e8f0; color: #94a3b8; font-size: 1.5rem; }
    
    .praktikum-info { display: flex; flex-direction: column; }
    .praktikum-name { font-size: 1.05rem; color: var(--text-main); font-weight: 700; }
    
    /* Action Buttons */
    .action-btn {
        width: 38px; height: 38px; border-radius: 10px; display: inline-flex; align-items: center;
        justify-content: center; border: none; cursor: pointer; transition: all 0.2s; text-decoration: none; font-size: 1rem;
    }
    
    .btn-edit { background: #eef2ff; color: var(--primary-color); }
    .btn-edit:hover { background: var(--primary-color); color: white; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(79, 70, 229, 0.2); }
    
    .btn-delete { background: #fef2f2; color: #ef4444; }
    .btn-delete:hover { background: #ef4444; color: white; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(239, 68, 68, 0.2); }
    
    .empty-table-state { padding: 4rem 2rem; text-align: center; display: flex; flex-direction: column; align-items: center; }
    .empty-icon-wrapper {
        width: 80px; height: 80px; background: #f8fafc; border-radius: 50%; display: flex; align-items: center;
        justify-content: center; font-size: 2.5rem; color: #cbd5e1; margin-bottom: 1.5rem;
    }
    .empty-table-state h4 { font-size: 1.2rem; font-weight: 800; color: var(--text-main); margin-bottom: 0.5rem; }
    .empty-table-state p { font-size: 0.95rem; color: var(--text-muted); }
</style>
@endpush
