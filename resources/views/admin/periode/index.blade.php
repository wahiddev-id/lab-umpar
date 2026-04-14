@extends('layouts.admin')

@section('title', 'Periode Pendaftaran')

@section('content')
<div class="main-content-wrapper">
    <!-- Header Banner -->
    <div class="page-banner">
        <div class="banner-bg"></div>
        <div class="banner-content">
            <div class="d-flex justify-content-between align-items-center relative z-10" style="display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 10;">
                <div>
                    <h2 class="banner-title">Manajemen Periode Pendaftaran</h2>
                    <p class="banner-subtitle">Kelola tahun akademik, semester, dan jadwal pendaftaran praktikum.</p>
                </div>
                <div class="banner-action">
                    <a href="{{ route('admin.periode.create') }}" class="btn-create">
                        <i class="fas fa-plus-circle"></i> Tambah Periode
                    </a>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="custom-alert success-alert">
            <div class="alert-icon"><i class="fas fa-check-circle"></i></div>
            <div class="alert-content">
                <h4>Berhasil!</h4>
                <p>{{ session('success') }}</p>
            </div>
            <button class="alert-close" onclick="this.parentElement.style.display='none';"><i class="fas fa-times"></i></button>
        </div>
    @endif

    @if(session('error'))
        <div class="custom-alert error-alert">
            <div class="alert-icon"><i class="fas fa-exclamation-circle"></i></div>
            <div class="alert-content">
                <h4>Gagal!</h4>
                <p>{{ session('error') }}</p>
            </div>
            <button class="alert-close" onclick="this.parentElement.style.display='none';"><i class="fas fa-times"></i></button>
        </div>
    @endif

    {{-- Filter Section --}}
    <div class="filter-card">
        <form action="{{ route('admin.periode.index') }}" method="GET">
            <div style="display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; justify-content: space-between !important; align-items: flex-end !important; gap: 2rem; width: 100%;">
                
                <!-- Kolom Kiri: Input Search -->
                <div style="flex: 1; min-width: 300px;">
                    <div class="form-group mb-0">
                        <label class="form-label" for="search"><i class="fas fa-search text-primary"></i> Cari Periode</label>
                        <div class="search-input-wrapper">
                            <input type="text" name="search" id="search" class="form-control-custom" 
                                   placeholder="Ketik tahun akademik atau semester..." value="{{ request('search') }}">
                            <button type="submit" class="btn-search">
                                <i class="fas fa-search"></i> Cari
                            </button>
                            @if(request('search'))
                                <a href="{{ route('admin.periode.index') }}" class="btn-reset" title="Reset Pencarian">
                                    <i class="fas fa-times"></i>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Kolom Kanan: Total Counter -->
                <div style="display: flex; align-items: center; gap: 1rem; flex-shrink: 0;">
                    <div class="periode-total-card">
                        <div class="periode-total-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div>
                            <span class="periode-total-label">Total Periode</span>
                            <strong class="periode-total-value">{{ $periode->total() ?? 0 }}</strong>
                        </div>
                    </div>
                </div>
                
            </div>
        </form>
    </div>

    {{-- Table Section --}}
    <div class="data-card">
        <div class="table-responsive">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th width="15%">Tahun Akademik</th>
                        <th width="15%">Semester</th>
                        <th width="15%">Praktikum Ke</th>
                        <th width="20%">Jadwal Pendaftaran</th>
                        <th width="15%">Status</th>
                        <th class="text-center" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($periode as $index => $p)
                        <tr class="table-row-hover">
                            <td class="text-center fw-bold text-muted">{{ $periode->firstItem() + $index }}</td>
                            <td>
                                <div class="font-weight-bold" style="color: var(--text-main); font-size: 0.95rem;">
                                    <i class="fas fa-book-open text-primary mr-2" style="margin-right:0.5rem"></i>
                                    {{ $p->tahun_akademik }}
                                </div>
                            </td>
                            <td>
                                <span class="badge-semester-outline">{{ ucfirst($p->semester) }}</span>
                            </td>
                            <td>
                                <span class="badge-praktikum">Praktikum Ke-{{ $p->praktikum_ke_romawi ?? $p->praktikum_ke }}</span>
                            </td>
                            <td>
                                <div class="date-range-badge">
                                    <div class="date-badge-item">
                                        <i class="far fa-calendar-check text-success"></i>
                                        <span>{{ \Carbon\Carbon::parse($p->tanggal_awal)->format('d M Y') }}</span>
                                    </div>
                                    <div class="date-badge-divider"><i class="fas fa-chevron-right"></i></div>
                                    <div class="date-badge-item">
                                        <i class="far fa-calendar-times text-danger"></i>
                                        <span>{{ \Carbon\Carbon::parse($p->tanggal_akhir)->format('d M Y') }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($p->is_aktif)
                                    <span class="status-badge success-badge">
                                        <i class="fas fa-check-circle"></i> Aktif
                                    </span>
                                @else
                                    <span class="status-badge secondary-badge">
                                        <i class="fas fa-toggle-off"></i> Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="text-center">
                                <div class="action-buttons justify-content-center">
                                    <a href="{{ route('admin.periode.edit', $p->id) }}" class="btn-action edit" title="Edit Periode">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.periode.destroy', $p->id) }}" method="POST" class="d-inline delete-form" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action delete" title="Hapus Periode" onclick="return confirm('Apakah Anda yakin ingin menghapus periode ini?');">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="fas fa-calendar-times"></i>
                                    </div>
                                    <h4>Belum Ada Data Periode</h4>
                                    <p class="text-muted">Data periode pendaftaran akan muncul di sini setelah ditambahkan.</p>
                                    <a href="{{ route('admin.periode.create') }}" class="btn-create mt-3" style="display:inline-flex;">
                                        <i class="fas fa-plus mr-2"></i> Tambah Periode Pertama
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($periode->hasPages())
            <div class="pagination-wrapper mt-4">
                {{ $periode->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    /* ========================================================
       PREMIUM INDEX PAGE DESIGN (PERIOD - INDIGO THEME)
       ======================================================== */
    :root {
        --primary-color: #4f46e5;
        --primary-light: #e0e7ff;
        --primary-dark: #3730a3;
        --secondary-color: #f8fafc;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --border-color: #e2e8f0;
        --radius-lg: 1rem;
        --radius-xl: 1.5rem;
    }

    body {
        background-color: #f1f5f9;
        font-family: 'Inter', sans-serif;
    }

    .main-content-wrapper { padding: 0 1.5rem 2rem 1.5rem; }

    /* Banner */
    .page-banner {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
        padding: 2.5rem 2rem 4rem 2rem; border-radius: 0 0 2rem 2rem;
        position: relative; overflow: hidden; margin-bottom: -2rem; margin-top: -1.5rem;
        margin-left: -1.5rem; margin-right: -1.5rem; box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.3);
    }
    .banner-bg {
        position: absolute; top: 0; left: 0; right: 0; bottom: 0;
        background-image: url('data:image/svg+xml,%3Csvg width="100" height="100" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"%3E%3Cpath d="M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3z" fill="%23ffffff" fill-opacity="0.05" fill-rule="evenodd"/%3E%3C/svg%3E');
    }
    .banner-title { color: white; font-size: 1.8rem; font-weight: 800; margin: 0 0 0.5rem 0; letter-spacing: -0.025em; }
    .banner-subtitle { color: var(--primary-light); font-size: 0.95rem; margin: 0; opacity: 0.9; }

    /* Button Create */
    .btn-create {
        background: white; color: var(--primary-color); padding: 0.75rem 1.5rem;
        border-radius: 50px; font-weight: 600; display: inline-flex; align-items: center;
        gap: 0.5rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); text-decoration: none; transition: all 0.3s;
    }
    .btn-create:hover { transform: translateY(-3px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); color: var(--primary-dark); }

    /* Total Card */
    .periode-total-card {
        background: white; border-radius: var(--radius-lg); padding: 1rem 1.5rem;
        display: flex; align-items: center; gap: 1rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border: 1px solid var(--border-color);
    }
    .periode-total-icon {
        width: 48px; height: 48px; border-radius: 12px; background: var(--primary-light);
        color: var(--primary-color); display: flex; align-items: center; justify-content: center; font-size: 1.5rem;
    }
    .periode-total-label { display: block; font-size: 0.85rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; }
    .periode-total-value { display: block; font-size: 1.5rem; font-weight: 800; color: var(--text-main); line-height: 1; margin-top: 0.25rem; }

    /* Filter Card */
    .filter-card {
        background: white; border-radius: var(--radius-xl); padding: 1.5rem; margin-bottom: 2rem;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); position: relative; z-index: 20; border: 1px solid rgba(226, 232, 240, 0.8);
    }
    .form-label { display: block; font-weight: 600; color: var(--text-main); margin-bottom: 0.5rem; font-size: 0.9rem; }
    .search-input-wrapper { display: flex; align-items: center; background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 0.3rem; transition: all 0.3s; }
    .search-input-wrapper:focus-within { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); background: white; }
    .form-control-custom { border: none; background: transparent; padding: 0.6rem 1rem; width: 100%; font-size: 0.95rem; color: var(--text-main); }
    .form-control-custom:focus { outline: none; }
    .btn-search { background: var(--primary-color); color: white; border: none; padding: 0.6rem 1.25rem; border-radius: 0.75rem; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; gap: 0.4rem; }
    .btn-search:hover { background: var(--primary-dark); }
    .btn-reset { background: #f1f5f9; color: #64748b; border: none; padding: 0.6rem 1rem; border-radius: 0.75rem; margin-left: 0.5rem; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center;}
    .btn-reset:hover { background: #e2e8f0; color: #ef4444; }

    /* Data Card & Table */
    .data-card {
        background: white; border-radius: var(--radius-xl); overflow: hidden;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); border: 1px solid rgba(226, 232, 240, 0.8);
        padding: 0 0.75rem;
    }
    .premium-table { width: 100%; border-collapse: separate; border-spacing: 0; }
    .premium-table th { background: #f8fafc; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; padding: 1.25rem 1.25rem; border-bottom: 2px solid var(--border-color); white-space: nowrap; }
    .premium-table td { padding: 1.25rem 1.25rem; vertical-align: middle; border-bottom: 1px solid var(--border-color); color: var(--text-main); }
    .premium-table th:first-child, .premium-table td:first-child { padding-left: 1.5rem; }
    .premium-table th:last-child, .premium-table td:last-child { padding-right: 1.5rem; }
    .table-row-hover { transition: all 0.2s; }
    .table-row-hover:hover { background-color: #f8fafc; }

    /* Badges */
    .badge-semester-outline { border: 1px solid var(--primary-color); color: var(--primary-color); padding: 0.35rem 0.8rem; border-radius: 50px; font-weight: 600; font-size: 0.85rem; display: inline-block; white-space: nowrap; }
    .badge-praktikum { background-color: var(--primary-light); color: var(--primary-dark); font-weight: 700; padding: 0.35rem 0.8rem; border-radius: 8px; font-size: 0.85rem; font-family: monospace; display: inline-block; white-space: nowrap; }
    
    .date-range-badge { display: flex; flex-direction: column; gap: 0.35rem; white-space: nowrap; }
    .date-badge-item { display: flex; align-items: center; gap: 0.5rem; font-size: 0.85rem; color: var(--text-main); font-weight: 500; }
    .date-badge-divider { display: none; }
    
    .status-badge { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.4rem 0.8rem; border-radius: 50px; font-size: 0.8rem; font-weight: 600; white-space: nowrap; }
    .success-badge { background-color: #dcfce7; color: #16a34a; }
    .secondary-badge { background-color: #f1f5f9; color: #64748b; }

    /* Actions */
    .action-buttons { display: flex; gap: 0.5rem; justify-content: center; align-items: center; }
    .btn-action { width: 36px; height: 36px; border-radius: 10px; border: none; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; font-size: 0.9rem; }
    .btn-action.edit { background: var(--primary-light); color: var(--primary-color); }
    .btn-action.edit:hover { background: var(--primary-color); color: white; transform: translateY(-2px); }
    .btn-action.delete { background: #fee2e2; color: #ef4444; }
    .btn-action.delete:hover { background: #ef4444; color: white; transform: translateY(-2px); }

    /* Empty State */
    .empty-state { text-align: center; padding: 3rem 1rem; }
    .empty-state-icon { font-size: 4rem; color: #cbd5e1; margin-bottom: 1.5rem; }
    .empty-state h4 { color: var(--text-main); font-weight: 700; margin-bottom: 0.5rem; }

    /* Alerts */
    .custom-alert { display: flex; align-items: flex-start; gap: 1rem; padding: 1.25rem; border-radius: var(--radius-lg); margin-bottom: 2rem; position: relative; animation: slideDown 0.4s ease-out; }
    .success-alert { background-color: #f0fdf4; border: 1px solid #bbf7d0; }
    .error-alert { background-color: #fef2f2; border: 1px solid #fecaca; }
    .alert-icon { font-size: 1.5rem; }
    .success-alert .alert-icon { color: #16a34a; }
    .error-alert .alert-icon { color: #dc2626; }
    .alert-content h4 { margin: 0 0 0.25rem 0; font-size: 1rem; font-weight: 700; }
    .success-alert .alert-content h4 { color: #166534; }
    .error-alert .alert-content h4 { color: #991b1b; }
    .alert-content p { margin: 0; font-size: 0.9rem; }
    .success-alert .alert-content p { color: #15803d; }
    .error-alert .alert-content p { color: #b91c1c; }
    .alert-close { position: absolute; top: 1rem; right: 1rem; background: transparent; border: none; font-size: 1.1rem; cursor: pointer; color: #94a3b8; transition: color 0.2s; }
    .alert-close:hover { color: var(--text-main); }

    @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }

    @media (max-width: 992px) {
        .page-banner .d-flex { flex-direction: column; gap: 1.5rem; align-items: flex-start !important; }
        .banner-action, .btn-create { width: 100%; justify-content: center; }
        .filter-card form > div { flex-direction: column !important; align-items: stretch !important; }
        .periode-total-card { justify-content: center; }
        .date-range-badge { display: flex; flex-direction: column; gap: 0.2rem;}
    }
</style>
@endpush
