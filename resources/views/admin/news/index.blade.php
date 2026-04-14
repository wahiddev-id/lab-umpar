@extends('layouts.admin')

@section('title', 'Manajemen Berita')

@section('content')
<!-- Header Page -->
<div class="page-header-wrapper">
    <div class="page-header-bg"></div>
    <div class="page-header-content">
        <div class="page-title-section">
            <div class="page-title-icon">
                <i class="fas fa-newspaper"></i>
            </div>
            <div class="page-title-text">
                <h1>Daftar Berita</h1>
                <p>Manajemen publikasi berita dan informasi</p>
            </div>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('admin.news.create') }}" class="btn-custom btn-primary-custom" style="min-height: 48px; min-width: 160px; justify-content: center; background: white; color: var(--primary-color);">
                <i class="fas fa-plus"></i>
                <span>Tambah Berita</span>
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

    {{-- Filter Section --}}
    <div class="filter-card">
        <form action="{{ route('admin.news.index') }}" method="GET" style="margin: 0; padding: 0;">
            <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important; align-items: flex-end !important; gap: 2rem; width: 100%;">
                <!-- Kolom Kiri: Search -->
                <div style="flex: 1; min-width: 250px;">
                    <label for="search" style="margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem; font-size: 0.8rem; font-weight: 700; color: var(--text-main); text-transform: uppercase; letter-spacing: 0.05em;">
                        <div class="label-icon"><i class="fas fa-search"></i></div>
                        Cari Berita
                    </label>
                    <div class="search-input-wrapper" style="position: relative;">
                        <input type="text" name="search" id="search" value="{{ request('search') }}" class="filter-input" placeholder="Masukkan judul berita atau penulis..." style="padding-left: 2.75rem; width: 100%;">
                        <i class="fas fa-search" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted);"></i>
                    </div>
                </div>
                
                <!-- Kolom Kanan: Total Counter + Reset -->
                <div style="display: flex; align-items: center; gap: 1rem; flex-shrink: 0;">
                    <div class="praktikum-total-card">
                        <div class="praktikum-total-icon">
                            <i class="fas fa-newspaper"></i>
                        </div>
                        <div>
                            <span class="praktikum-total-label">Total Berita</span>
                            <strong class="praktikum-total-value">{{ $news->count() ?? 0 }}</strong>
                        </div>
                    </div>

                    @if(request('search'))
                    <a href="{{ route('admin.news.index') }}" class="btn-custom btn-reset" style="white-space: nowrap; height: 54px; display: flex; align-items: center; border-radius: 12px; padding: 0 1.25rem;">
                        <i class="fas fa-times"></i> Reset
                    </a>
                    @endif
                    <button type="submit" class="btn-custom" style="white-space: nowrap; height: 54px; display: flex; align-items: center; border-radius: 12px; background: var(--primary-color); color: white; padding: 0 1.25rem;">
                        <i class="fas fa-search"></i> Cari
                    </button>
                </div>
            </div>
        </form>
    </div>

    {{-- Table Section --}}
    <div class="data-card">
        <div class="table-responsive">
            <table class="modern-table">
                <thead>
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="15%" class="text-center">Banner</th>
                        <th width="45%">Informasi Berita</th>
                        <th width="20%">Penulis</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($news as $index => $item)
                    <tr class="table-row-animate" style="animation-delay: {{ $index * 0.05 }}s;">
                        <td class="text-center">
                            <span class="row-number">{{ $loop->iteration }}</span>
                        </td>
                        <td class="text-center">
                            <div style="display: flex; justify-content: center;">
                                @if($item->image)
                                    <div class="lab-image-container" style="width: 100px; height: 60px;">
                                        <img src="{{ Str::startsWith($item->image, ['http://', 'https://']) ? $item->image : asset('storage/' . $item->image) }}" alt="{{ $item->title }}" class="lab-image">
                                    </div>
                                @else
                                    <div class="lab-image-container empty-image" style="width: 100px; height: 60px;">
                                        <i class="far fa-image"></i>
                                    </div>
                                @endif
                            </div>
                        </td>
                        <td class="text-left">
                            <div class="praktikum-info">
                                <strong class="praktikum-name" style="margin-bottom: 0.25rem;">{{ $item->title }}</strong>
                                <div class="text-xs text-slate-500" style="color: var(--primary-color); font-size: 0.85rem; font-weight: 600;">
                                    <i class="far fa-calendar-alt mr-1"></i> {{ $item->published_at ? $item->published_at->format('d M Y') : '-' }}
                                </div>
                            </div>
                        </td>
                        <td>
                            <div style="display: inline-flex; align-items: center; gap: 0.5rem; background: var(--bg-body); padding: 0.4rem 0.8rem; border-radius: 8px; border: 1px solid var(--border-color);">
                                <div style="width: 24px; height: 24px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-light), var(--primary-color)); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: bold;">
                                    {{ substr($item->author ?? 'A', 0, 1) }}
                                </div>
                                <span style="font-size: 0.85rem; font-weight: 600; color: var(--text-main);">
                                    {{ $item->author ?? 'Admin' }}
                                </span>
                            </div>
                        </td>
                        <td class="text-center">
                            <div class="action-buttons" style="display: flex; justify-content: center; gap: 0.5rem;">
                                <a href="{{ route('admin.news.edit', $item->id) }}" class="action-btn btn-edit" title="Edit Berita">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.news.destroy', $item->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus berita ini?');" style="display:inline;">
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
                                    <i class="far fa-newspaper"></i>
                                </div>
                                <h4>Data Berita Tidak Ditemukan</h4>
                                <p>Belum ada data berita yang dipublikasikan saat ini.</p>
                                @if(request('search'))
                                    <a href="{{ route('admin.news.index') }}" class="btn-custom btn-reset mt-3" style="display: inline-flex;">
                                        <i class="fas fa-sync-alt"></i> Reset Pencarian
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if(method_exists($news, 'hasPages') && $news->hasPages())
        <div class="pagination-wrapper" style="padding: 1rem 1.5rem; border-top: 1px solid var(--border-color); background: white;">
            {{ $news->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    /* ========================================================
       PREMIUM ADMIN NEWS DESIGN (INDIGO THEME)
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
        
        --success: #10b981;
        --danger: #ef4444;
        --warning: #f59e0b;
        --info: #0ea5e9;
        
        --radius-sm: 8px;
        --radius-md: 12px;
        --radius-lg: 16px;
        --radius-xl: 24px;
        
        --shadow-sm: 0 1px 3px rgba(0,0,0,0.05);
        --shadow-md: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03);
        --shadow-lg: 0 10px 25px -3px rgba(0,0,0,0.05), 0 4px 6px -2px rgba(0,0,0,0.025);
    }
    
    /* Global Adjustments */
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

    .page-header-wrapper::after {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 250px;
        height: 250px;
        background: rgba(255, 255, 255, 0.05);
        border-radius: 50%;
        border: 2px solid rgba(255, 255, 255, 0.1);
        pointer-events: none;
        z-index: 1;
    }

    .page-header-wrapper::before {
        content: '';
        position: absolute;
        bottom: -80px;
        right: 150px;
        width: 180px;
        height: 180px;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 50%;
        border: 1px dashed rgba(255, 255, 255, 0.1);
        pointer-events: none;
        z-index: 0;
    }
    
    .page-header-content {
        position: relative;
        z-index: 2;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1.5rem;
    }
    
    .page-title-section {
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }
    
    .page-title-icon {
        width: 60px;
        height: 60px;
        background: rgba(255, 255, 255, 0.2);
        color: white;
        border-radius: var(--radius-lg);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.8rem;
        box-shadow: none;
        backdrop-filter: blur(4px);
    }
    
    .page-title-text h1 {
        font-size: 1.6rem;
        font-weight: 800;
        color: white;
        margin: 0 0 0.25rem 0;
        letter-spacing: -0.02em;
    }
    
    .page-title-text p {
        margin: 0;
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.95rem;
        font-weight: 500;
    }
    
    .page-header-actions {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }
    
    /* Buttons */
    .btn-custom {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.7rem 1.4rem;
        border-radius: var(--radius-md);
        font-size: 0.9rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: none;
        cursor: pointer;
    }
    
    .btn-custom i { font-size: 1rem; }
    
    .btn-primary-custom {
        background: white;
        color: var(--primary-color);
        box-shadow: 0 4px 12px rgba(255, 255, 255, 0.2);
    }
    .btn-primary-custom:hover { 
        transform: translateY(-2px); 
        box-shadow: 0 6px 16px rgba(255, 255, 255, 0.3); 
        color: var(--primary-dark); 
    }
    
    .btn-reset {
        background: white;
        color: var(--text-muted);
        border: 1px solid var(--border-color);
    }
    .btn-reset:hover {
        background: #fef2f2;
        color: var(--danger);
        border-color: #fecaca;
    }
    
    /* Filter Card */
    .filter-card {
        background: white;
        border-radius: var(--radius-xl);
        padding: 1.5rem 2rem;
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-color);
        position: relative;
    }
    
    .label-icon {
        width: 24px;
        height: 24px;
        background: var(--bg-body);
        color: var(--primary-color);
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
    }
    
    .filter-input {
        width: 100%;
        padding: 0.85rem 1.25rem;
        border: 2px solid var(--border-color);
        border-radius: var(--radius-md);
        font-size: 0.95rem;
        color: var(--text-main);
        background: #f8fafc;
        transition: all 0.2s;
        font-weight: 500;
    }
    
    .filter-input:focus {
        border-color: var(--primary-light);
        background: white;
        outline: none;
        box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
    }
    
    /* Total Card Sidebar/Info */
    .praktikum-total-card {
        background: var(--bg-body);
        border: 2px solid var(--border-color);
        padding: 0.85rem 1.5rem;
        border-radius: var(--radius-md);
        display: flex;
        align-items: center;
        gap: 1rem;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.02), 0 1px 3px rgba(0,0,0,0.04);
        height: 54px;
    }
    
    .praktikum-total-icon {
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
        color: var(--primary-dark);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
        box-shadow: 0 2px 6px rgba(99, 102, 241, 0.2);
    }
    
    .praktikum-total-label {
        display: block;
        font-size: 0.65rem;
        color: var(--text-muted);
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        line-height: 1;
        margin-bottom: 0.2rem;
    }
    
    .praktikum-total-value {
        display: block;
        font-size: 1.1rem;
        font-weight: 800;
        color: var(--text-main);
        line-height: 1;
    }

    /* Table Section */
    .data-card {
        background: white;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-md);
        border: 1px solid var(--border-color);
        overflow: hidden;
    }
    
    .table-responsive {
        width: 100%;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
    }
    
    .modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }
    
    .modern-table th {
        background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%);
        padding: 1.25rem 1.5rem;
        font-size: 0.8rem;
        font-weight: 800;
        color: var(--primary-dark);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border-bottom: 2px solid var(--border-color);
        white-space: nowrap;
    }
    
    .modern-table td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.2s;
    }
    
    .modern-table tbody tr {
        transition: all 0.3s ease;
    }
    
    .modern-table tbody tr:hover td {
        background-color: #f8fafc;
    }
    
    /* Row Animation */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .table-row-animate {
        animation: fadeInUp 0.4s ease forwards;
        opacity: 0;
    }
    
    /* Elements inside table */
    .row-number {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: var(--bg-body);
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 700;
        color: var(--text-muted);
    }
    
    /* Lab Image */
    .lab-image-container {
        border-radius: var(--radius-md);
        overflow: hidden;
        border: 2px solid #e0e7ff;
        box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        display: flex;
        align-items: center;
        justify-content: center;
        background: white;
    }
    
    .lab-image {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    
    .empty-image {
        background: #f1f5f9;
        border-color: #e2e8f0;
        color: #94a3b8;
        font-size: 1.5rem;
        width: 100%;
        height: 100%;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .praktikum-info {
        display: flex;
        flex-direction: column;
    }
    
    .praktikum-name {
        font-size: 1.05rem;
        color: var(--text-main);
        font-weight: 700;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;  
        overflow: hidden;
    }
    
    /* Action Buttons */
    .action-btn {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
        text-decoration: none;
        font-size: 1rem;
    }
    
    .btn-edit {
        background: #eef2ff;
        color: var(--primary-color);
    }
    
    .btn-edit:hover {
        background: var(--primary-color);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(79, 70, 229, 0.2);
    }
    
    .btn-delete {
        background: #fef2f2;
        color: var(--danger);
    }
    
    .btn-delete:hover {
        background: var(--danger);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 10px rgba(239, 68, 68, 0.2);
    }
    
    /* Empty State */
    .empty-table-state {
        padding: 4rem 2rem;
        text-align: center;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    
    .empty-icon-wrapper {
        width: 80px;
        height: 80px;
        background: #f8fafc;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: #cbd5e1;
        margin-bottom: 1.5rem;
        box-shadow: inset 0 2px 4px rgba(0,0,0,0.02);
    }
    
    .empty-table-state h4 {
        font-size: 1.2rem;
        font-weight: 800;
        color: var(--text-main);
        margin-bottom: 0.5rem;
    }
    
    .empty-table-state p {
        font-size: 0.95rem;
        color: var(--text-muted);
        max-width: 400px;
        margin-bottom: 0;
        line-height: 1.5;
    }
    
    /* Responsive Adjustments */
    @media (max-width: 768px) {
        .page-header-content {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .page-header-actions {
            width: 100%;
        }
        
        .btn-custom {
            width: 100%;
            justify-content: center;
        }
        
        .filter-card form > div {
            flex-direction: column !important;
            align-items: stretch !important;
        }
    }
    
    /* Pagination Styles */
    .pagination-wrapper .pagination {
        display: flex;
        padding-left: 0;
        list-style: none;
        margin: 0;
        gap: 0.25rem;
        justify-content: center;
    }
    
    .pagination-wrapper .page-item.active .page-link {
        background-color: var(--primary-color);
        border-color: var(--primary-color);
        color: white;
    }
    
    .pagination-wrapper .page-link {
        position: relative;
        display: block;
        padding: 0.5rem 0.75rem;
        margin-left: -1px;
        line-height: 1.25;
        color: var(--text-main);
        background-color: white;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        transition: all 0.2s;
    }
    
    .pagination-wrapper .page-link:hover {
        background-color: #f1f5f9;
        color: var(--primary-color);
    }
    
    .pagination-wrapper .page-item.disabled .page-link {
        color: var(--text-muted);
        pointer-events: none;
        background-color: #f8fafc;
        border-color: var(--border-color);
    }
</style>
@endpush
