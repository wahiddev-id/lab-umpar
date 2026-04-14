@extends('layouts.admin')

@section('title', 'Data Ruangan')

@section('content')
<!-- Header Page -->
<div class="page-header-wrapper">
    <div class="page-header-bg"></div>
    <div class="page-header-content">
        <div class="page-title-section">
            <div class="page-title-icon">
                <i class="fas fa-door-open"></i>
            </div>
            <div class="page-title-text">
                <h1>Daftar Ruangan</h1>
                <p>Manajemen data ruangan laboratorium</p>
            </div>
        </div>
        <div class="page-header-actions">
            <a href="{{ route('admin.ruangan.create') }}" class="btn-custom btn-primary-custom" style="min-height: 48px; background: white; color: var(--primary-color);">
                <i class="fas fa-plus"></i>
                <span>Tambah Ruangan</span>
            </a>
        </div>
    </div>
</div>

<div class="content-wrapper">
    {{-- Filter Section --}}
    <div class="filter-card">
        <form action="{{ route('admin.ruangan.index') }}" method="GET" style="margin: 0; padding: 0;">
            <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important; align-items: flex-end !important; gap: 2rem; width: 100%;">
                
                <!-- Kolom Kiri: Filter Pencarian -->
                <div style="flex: 1; min-width: 250px;">
                    <label for="search" style="margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.5rem; font-size: 0.8rem; font-weight: 700; color: var(--text-main); text-transform: uppercase; letter-spacing: 0.05em;">
                        <div class="label-icon"><i class="fas fa-search"></i></div>
                        Cari Ruangan
                    </label>
                    <div class="search-input-wrapper" style="position: relative; display: flex;">
                        <input type="text" name="search" id="search" class="filter-input" 
                               placeholder="Cari Kode atau Nama Ruangan..." value="{{ request('search') }}"
                               style="border-top-right-radius: 0; border-bottom-right-radius: 0; border-right: none;">
                        <button type="submit" class="btn-custom btn-search-submit" style="background: var(--primary-color); color: white; border-top-left-radius: 0; border-bottom-left-radius: 0; border-top-right-radius: var(--radius-md); border-bottom-right-radius: var(--radius-md); padding: 0 1.5rem; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; transition: all 0.2s;">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>

                <!-- Kolom Kanan: Total Counter + Reset -->
                <div style="display: flex; align-items: center; gap: 1rem; flex-shrink: 0;">
                    <div class="praktikum-total-card">
                        <div class="praktikum-total-icon">
                            <i class="fas fa-door-open"></i>
                        </div>
                        <div>
                            <span class="praktikum-total-label">Total Ruangan</span>
                            <strong class="praktikum-total-value">{{ $ruangan->total() }}</strong>
                        </div>
                    </div>

                    @if(request('search'))
                    <a href="{{ route('admin.ruangan.index') }}" class="btn-custom btn-reset" style="white-space: nowrap; height: 54px; display: flex; align-items: center; border-radius: 12px;">
                        <i class="fas fa-times"></i> Reset
                    </a>
                    @endif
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
                        <th width="15%" class="text-center">Kode</th>
                        <th width="35%" class="text-left">Nama Ruangan</th>
                        <th width="15%" class="text-center">Kapasitas</th>
                        <th width="15%" class="text-center">Status</th>
                        <th width="15%" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($ruangan as $index => $r)
                    <tr class="table-row-animate" style="animation-delay: {{ $index * 0.05 }}s;">
                        <td class="text-center">
                            <span class="row-number">{{ $ruangan->firstItem() + $index }}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge-praktikum">
                                {{ strtoupper($r->kode_ruangan) }}
                            </span>
                        </td>
                        <td class="text-left">
                            <div class="praktikum-info">
                                <strong class="praktikum-name">{{ $r->nama_ruangan }}</strong>
                            </div>
                        </td>
                        <td class="text-center">
                            <span style="font-weight: 600; color: var(--text-main); font-size: 0.95rem;">
                                <i class="fas fa-users" style="color: var(--text-muted); margin-right: 0.25rem;"></i> {{ $r->kapasitas ?? '-' }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if($r->status === 'aktif')
                                <span class="status-badge status-active">Aktif</span>
                            @else
                                <span class="status-badge status-inactive">Nonaktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <div class="action-buttons" style="display: flex; justify-content: center; gap: 0.5rem;">
                                <a href="{{ route('admin.ruangan.edit', $r) }}" class="action-btn btn-edit" title="Edit Ruangan">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form action="{{ route('admin.ruangan.destroy', $r) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus ruangan ini?');" style="display:inline;">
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
                        <td colspan="6">
                            <div class="empty-table-state">
                                <div class="empty-icon-wrapper">
                                    <i class="fas fa-door-open"></i>
                                </div>
                                <h4>Data Ruangan Tidak Ditemukan</h4>
                                <p>Belum ada data ruangan yang terdaftar atau sesuai filter pencarian Anda.</p>
                                @if(request('search'))
                                    <a href="{{ route('admin.ruangan.index') }}" class="btn-custom btn-reset mt-3" style="display: inline-flex;">
                                        <i class="fas fa-sync-alt"></i> Reset Filter
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($ruangan->hasPages())
        <div class="pagination-container">
            {{ $ruangan->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    /* ========================================================
       PREMIUM ADMIN RUANGAN DESIGN (INDIGO THEME)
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
    
    .btn-search-submit:hover {
        background: var(--primary-dark) !important;
    }

    .btn-reset {
        background: white;
        color: var(--text-muted);
        border: 1px solid var(--border-color);
    }
    .btn-reset:hover {
        background: #f1f5f9;
        color: var(--danger);
        border-color: #cbd5e1;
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
        height: 54px; /* Ensure match with adjacent button */
    }
    
    .filter-input:focus {
        border-color: var(--primary-light);
        background: white;
        outline: none;
        box-shadow: none; /* Removed box-shadow so it doesn't overlap the adjancent button border */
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

    .modern-table th.text-left { text-align: left; }
    
    .modern-table td {
        padding: 1.25rem 1.5rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        transition: background-color 0.2s;
        white-space: nowrap;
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
    
    .badge-praktikum {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0.5rem 1rem;
        background: #eef2ff;
        color: #4f46e5;
        border: 1px solid #c7d2fe;
        border-radius: 8px;
        font-weight: 700;
        font-family: 'Courier New', Courier, monospace;
        font-size: 0.95rem;
        min-width: 60px;
    }
    
    .praktikum-info {
        display: flex;
        flex-direction: column;
    }
    
    .praktikum-name {
        font-size: 1.05rem;
        color: var(--text-main);
        font-weight: 700;
    }

    /* Status Badge */
    .status-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.35rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }
    
    .status-active {
        background: #dcfce7;
        color: #16a34a;
        border: 1px solid #bbf7d0;
    }
    
    .status-inactive {
        background: #fee2e2;
        color: #ef4444;
        border: 1px solid #fecaca;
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
    
    /* Pagination Container */
    .pagination-container {
        padding: 1.5rem 2rem;
        border-top: 1px solid var(--border-color);
        background: white;
        display: flex;
        justify-content: center;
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
</style>
@endpush
