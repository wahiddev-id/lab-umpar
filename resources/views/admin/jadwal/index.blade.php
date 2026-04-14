@extends('layouts.admin')

@section('title', 'Jadwal Praktikum')

@section('content')
<div class="main-content-wrapper">
    <!-- Header Banner -->
    <div class="page-banner">
        <div class="banner-bg"></div>
        <div class="banner-content">
            <div class="d-flex justify-content-between align-items-center relative z-10" style="display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 10;">
                <div>
                    <h2 class="banner-title">Manajemen Jadwal Praktikum</h2>
                    <p class="banner-subtitle">Atur jadwal, alokasi kelas, dan instruktur untuk setiap sesi praktikum.</p>
                </div>
                <div class="banner-actions" style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                    <a href="{{ route('admin.jadwal.export-pdf', request()->all()) }}" class="btn-custom btn-pdf" target="_blank">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>
                    <a href="{{ route('admin.jadwal.index') }}" class="btn-custom btn-refresh">
                        <i class="fas fa-sync-alt"></i> Refresh
                    </a>
                    <a href="{{ route('admin.jadwal.create') }}" class="btn-custom btn-create">
                        <i class="fas fa-plus-circle"></i> Tambah Jadwal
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

    {{-- Filter Section --}}
    <div class="filter-card">
        <form action="{{ route('admin.jadwal.index') }}" method="GET">
            <div class="filter-flex-container">
                
                <div class="filter-item">
                    <label class="form-label" for="kelas_id"><i class="fas fa-layer-group text-primary"></i> Filter Kelas</label>
                    <div class="select-wrapper">
                        <select name="kelas_id" id="kelas_id" class="form-control-custom" onchange="this.form.submit()">
                            <option value="">-- Semua Kelas --</option>
                            @foreach($kelas_filter as $k)
                                <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="filter-item">
                    <label class="form-label" for="praktikum_id"><i class="fas fa-flask text-primary"></i> Filter Praktikum</label>
                    <div class="select-wrapper">
                        <select name="praktikum_id" id="praktikum_id" class="form-control-custom" onchange="this.form.submit()">
                            <option value="">-- Semua Praktikum --</option>
                            @foreach($praktikum_filter as $p)
                                <option value="{{ $p->id }}" {{ request('praktikum_id') == $p->id ? 'selected' : '' }}>
                                    {{ $p->nama_praktikum }} (Ke-{{ $p->praktikum_ke }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="filter-item search-item">
                    <label class="form-label" for="search"><i class="fas fa-search text-primary"></i> Cari Jadwal</label>
                    <div class="search-input-wrapper">
                        <input type="text" name="search" id="search" class="form-control-custom" 
                               placeholder="Cari matkul, sesi..." value="{{ request('search') }}">
                        <button type="submit" class="btn-search">
                            <i class="fas fa-search"></i>
                        </button>
                        @if(request('search') || request('kelas_id') || request('praktikum_id'))
                            <a href="{{ route('admin.jadwal.index') }}" class="btn-reset" title="Reset Semua Filter">
                                <i class="fas fa-times"></i>
                            </a>
                        @endif
                    </div>
                </div>

                <div class="filter-item total-item">
                    <div class="jadwal-total-card">
                        <div class="jadwal-total-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div>
                            <span class="jadwal-total-label">Total Sesi</span>
                            <strong class="jadwal-total-value">{{ $jadwal->total() ?? 0 }}</strong>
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
                        <th width="15%">Waktu & Hari</th>
                        <th width="15%">Kelas</th>
                        <th width="20%">Mata Kuliah & Praktikum</th>
                        <th width="20%">Instruktur</th>
                        <th class="text-center" width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($jadwal as $index => $j)
                        <tr class="table-row-hover {{ $j->is_nilai_final ? 'row-finalized' : '' }}">
                            <td class="text-center fw-bold text-muted">{{ $jadwal->firstItem() + $index }}</td>
                            <td>
                                <div class="time-info-modern">
                                    <span class="day-badge-modern">{{ $j->hari }}</span>
                                    <div class="time-range-modern">
                                        <i class="far fa-clock text-primary"></i> 
                                        <span>{{ substr($j->jam_mulai, 0, 5) }} - {{ substr($j->jam_selesai, 0, 5) }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge-class-modern">
                                    <i class="fas fa-users" style="margin-right: 4px;"></i> {{ $j->kelas->nama_kelas ?? 'Belum Diatur' }}
                                </span>
                            </td>
                            <td>
                                <div class="course-info-modern">
                                    <div class="course-name">{{ $j->mata_kuliah ?? '-' }}</div>
                                    <div class="praktikum-detail">
                                        <i class="fas fa-vial text-primary"></i>
                                        <span>{{ $j->praktikum->nama_praktikum ?? '-' }}</span>
                                        <span class="badge-ke">Ke-{{ $j->praktikum->praktikum_ke ?? '-' }}</span>
                                    </div>
                                    @if($j->is_nilai_final)
                                        <span class="badge-nilai-final"><i class="fas fa-check-circle"></i> Nilai Final</span>
                                    @endif
                                </div>
                            </td>
                            <td>
                                <div class="instructor-profile">
                                    <div class="avatar-circle">
                                        {{ substr($j->instruktur->nama ?? 'U', 0, 1) }}
                                    </div>
                                    <div class="instructor-details">
                                        <div class="instructor-name">{{ $j->instruktur->nama ?? 'Belum Ada Instruktur' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="action-buttons justify-content-center">
                                    <a href="{{ route('admin.jadwal.show', $j->id) }}" class="btn-action view" title="Detail Jadwal">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.jadwal.edit', $j->id) }}" class="btn-action edit" title="Edit Jadwal">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.jadwal.destroy', $j->id) }}" method="POST" class="d-inline delete-form" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action delete" title="Hapus Jadwal" onclick="return confirm('Apakah Anda yakin ingin menghapus jadwal ini?');">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="fas fa-calendar-times"></i>
                                    </div>
                                    <h4>Belum Ada Jadwal Praktikum</h4>
                                    <p class="text-muted">Data jadwal praktikum akan muncul di sini setelah ditambahkan.</p>
                                    @if(request('search') || request('kelas_id') || request('praktikum_id'))
                                        <a href="{{ route('admin.jadwal.index') }}" class="btn-create mt-3" style="display:inline-flex; border: 1px solid var(--border-color); color: var(--text-main);">
                                            <i class="fas fa-sync-alt mr-2"></i> Reset Filter
                                        </a>
                                    @else
                                        <a href="{{ route('admin.jadwal.create') }}" class="btn-create mt-3" style="display:inline-flex;">
                                            <i class="fas fa-plus mr-2"></i> Tambah Jadwal Pertama
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($jadwal->hasPages())
            <div class="pagination-wrapper mt-4">
                {{ $jadwal->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    /* ========================================================
       PREMIUM INDEX PAGE DESIGN (JADWAL - INDIGO THEME)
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

    /* Custom Buttons in Banner */
    .btn-custom {
        padding: 0.6rem 1.25rem; border-radius: 50px; font-weight: 600; display: inline-flex;
        align-items: center; gap: 0.5rem; text-decoration: none; transition: all 0.3s; font-size: 0.9rem;
    }
    .btn-create { background: white; color: var(--primary-color); box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); }
    .btn-create:hover { transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1); color: var(--primary-dark); }
    
    .btn-refresh { background: rgba(255, 255, 255, 0.2); color: white; border: 1px solid rgba(255, 255, 255, 0.1); backdrop-filter: blur(4px); }
    .btn-refresh:hover { background: rgba(255, 255, 255, 0.3); transform: translateY(-2px); color: white; }

    .btn-pdf { background: #ef4444; color: white; box-shadow: 0 4px 6px -1px rgba(239, 68, 68, 0.4); border: 1px solid #dc2626;}
    .btn-pdf:hover { background: #dc2626; transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(239, 68, 68, 0.4); color: white;}

    /* Filter Card */
    .filter-card {
        background: white; border-radius: var(--radius-xl); padding: 1.5rem; margin-bottom: 2rem;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); position: relative; z-index: 20; border: 1px solid rgba(226, 232, 240, 0.8);
    }
    .filter-flex-container { display: flex; flex-wrap: wrap; gap: 1.5rem; align-items: flex-end; width: 100%; }
    .filter-item { flex: 1; min-width: 200px; }
    .search-item { flex: 2; min-width: 250px; }
    .total-item { flex: 0; min-width: auto; }
    
    .form-label { display: block; font-weight: 600; color: var(--text-main); margin-bottom: 0.5rem; font-size: 0.9rem; }
    
    .select-wrapper { position: relative; background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-lg); overflow: hidden; }
    .select-wrapper::after { content: '\f107'; font-family: 'Font Awesome 5 Free'; font-weight: 900; position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none; }
    .select-wrapper select { appearance: none; width: 100%; border: none; background: transparent; padding: 0.75rem 2.5rem 0.75rem 1rem; font-size: 0.95rem; color: var(--text-main); cursor: pointer; }
    .select-wrapper select:focus { outline: none; background: white; }
    .select-wrapper:focus-within { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }

    .search-input-wrapper { display: flex; align-items: center; background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-lg); padding: 0.3rem; transition: all 0.3s; }
    .search-input-wrapper:focus-within { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); background: white; }
    .form-control-custom { border: none; background: transparent; padding: 0.45rem 1rem; width: 100%; font-size: 0.95rem; color: var(--text-main); }
    .form-control-custom:focus { outline: none; }
    .btn-search { background: var(--primary-color); color: white; border: none; padding: 0.5rem 1rem; border-radius: 0.75rem; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; }
    .btn-search:hover { background: var(--primary-dark); }
    .btn-reset { background: #fee2e2; color: #ef4444; border: none; width: 36px; height: 36px; border-radius: 0.75rem; margin-left: 0.5rem; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; text-decoration: none;}
    .btn-reset:hover { background: #ef4444; color: white; }

    /* Total Card */
    .jadwal-total-card {
        background: white; border-radius: var(--radius-lg); padding: 0.75rem 1.25rem;
        display: flex; align-items: center; gap: 1rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); border: 1px solid var(--border-color); white-space: nowrap;
    }
    .jadwal-total-icon {
        width: 44px; height: 44px; border-radius: 12px; background: var(--primary-light);
        color: var(--primary-color); display: flex; align-items: center; justify-content: center; font-size: 1.25rem;
    }
    .jadwal-total-label { display: block; font-size: 0.75rem; color: var(--text-muted); font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; }
    .jadwal-total-value { display: block; font-size: 1.25rem; font-weight: 800; color: var(--text-main); line-height: 1; margin-top: 0.15rem; }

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

    /* Custom Table Components */
    .time-info-modern { display: flex; flex-direction: column; gap: 0.4rem; align-items: flex-start; }
    .day-badge-modern { background: var(--primary-light); color: var(--primary-dark); padding: 0.2rem 0.6rem; border-radius: 6px; font-size: 0.75rem; font-weight: 700; text-transform: uppercase; display: inline-block; white-space: nowrap;}
    .time-range-modern { color: var(--text-muted); font-size: 0.85rem; display: flex; align-items: center; gap: 0.35rem; font-weight: 500; white-space: nowrap;}
    
    .badge-class-modern { background: #e0f2fe; color: #0284c7; padding: 0.3rem 0.75rem; border-radius: 50px; font-size: 0.85rem; font-weight: 600; border: 1px solid #bae6fd; display: inline-block; white-space: nowrap;}

    .course-info-modern { display: flex; flex-direction: column; gap: 0.25rem; }
    .course-name { font-weight: 700; color: var(--text-main); font-size: 0.95rem; }
    .praktikum-detail { display: flex; align-items: center; gap: 0.4rem; font-size: 0.85rem; color: var(--text-muted); }
    .badge-ke { background: #f1f5f9; color: #475569; padding: 0.1rem 0.4rem; border-radius: 4px; font-size: 0.75rem; font-weight: 600; border: 1px solid #e2e8f0; }

    .instructor-profile { display: flex; align-items: center; gap: 0.75rem; }
    .avatar-circle { width: 36px; height: 36px; border-radius: 50%; background: linear-gradient(135deg, var(--primary-color) 0%, #818cf8 100%); color: white; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1rem; flex-shrink: 0; border: 2px solid #e0e7ff; }
    .instructor-name { font-weight: 600; color: var(--text-main); font-size: 0.9rem; }

    /* Actions */
    .action-buttons { display: flex; gap: 0.5rem; justify-content: center; align-items: center; }
    .btn-action { width: 34px; height: 34px; border-radius: 10px; border: none; display: flex; align-items: center; justify-content: center; cursor: pointer; transition: all 0.2s; font-size: 0.9rem; }
    .btn-action.view { background: #f0fdf4; color: #16a34a; }
    .btn-action.view:hover { background: #16a34a; color: white; transform: translateY(-2px); }
    .btn-action.edit { background: var(--primary-light); color: var(--primary-color); }
    .btn-action.edit:hover { background: var(--primary-color); color: white; transform: translateY(-2px); }
    .btn-action.delete { background: #fef2f2; color: #ef4444; }
    .btn-action.delete:hover { background: #ef4444; color: white; transform: translateY(-2px); }

    /* Empty State */
    .empty-state { text-align: center; padding: 3rem 1rem; }
    .empty-state-icon { font-size: 4rem; color: #cbd5e1; margin-bottom: 1.5rem; }
    .empty-state h4 { color: var(--text-main); font-weight: 700; margin-bottom: 0.5rem; }

    /* Alerts */
    .custom-alert { display: flex; align-items: flex-start; gap: 1rem; padding: 1.25rem; border-radius: var(--radius-lg); margin-bottom: 2rem; position: relative; animation: slideDown 0.4s ease-out; background-color: #f0fdf4; border: 1px solid #bbf7d0; }
    .alert-icon { font-size: 1.5rem; color: #16a34a; }
    .alert-content h4 { margin: 0 0 0.25rem 0; font-size: 1rem; font-weight: 700; color: #166534; }
    .alert-content p { margin: 0; font-size: 0.9rem; color: #15803d; }
    .alert-close { position: absolute; top: 1rem; right: 1rem; background: transparent; border: none; font-size: 1.1rem; cursor: pointer; color: #94a3b8; transition: color 0.2s; }
    .alert-close:hover { color: var(--text-main); }
    @keyframes slideDown { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }

    /* Finalized Row Indicator */
    .row-finalized { background: #f0fdf4 !important; border-left: 3px solid #10b981; }
    .row-finalized:hover { background: #ecfdf5 !important; }
    .badge-nilai-final { 
        display: inline-flex; align-items: center; gap: 0.35rem; margin-top: 0.35rem;
        background: #dcfce7; color: #16a34a; padding: 0.2rem 0.6rem; border-radius: 6px;
        font-size: 0.72rem; font-weight: 700; border: 1px solid #bbf7d0;
    }

    @media (max-width: 992px) {
        .page-banner .d-flex { flex-direction: column; gap: 1.5rem; align-items: flex-start !important; }
        .banner-actions { width: 100%; justify-content: flex-start; }
        .filter-item { min-width: 100%; }
        .jadwal-total-card { justify-content: center; }
    }
</style>
@endpush
