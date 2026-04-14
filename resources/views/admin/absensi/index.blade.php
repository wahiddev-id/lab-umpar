@extends('layouts.admin')

@section('title', 'Absensi Praktikum')

@section('content')
<div class="main-content-wrapper">
    <!-- Header Banner -->
    <div class="page-banner">
        <div class="banner-bg"></div>
        <div class="banner-content">
            <div class="d-flex justify-content-between align-items-center relative z-10" style="display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 10;">
                <div>
                    <h2 class="banner-title">Manajemen Absensi</h2>
                    <p class="banner-subtitle">Pilih jadwal rekap untuk melihat maupun mengisi kehadiran mahasiswa pada sesi pertemuan.</p>
                </div>
                <div class="banner-actions">
                    <a href="{{ route('admin.absensi.laporan') }}" class="btn-custom btn-report">
                        <i class="fas fa-chart-line"></i> Cetak Laporan
                    </a>
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Section --}}
    <div class="filter-card">
        <form action="{{ route('admin.absensi.index') }}" method="GET" class="filter-form">
            <div class="filter-flex-container">
                <div class="filter-item">
                    <label class="form-label" for="jadwal_id"><i class="fas fa-filter text-primary"></i> Filter Jadwal & Kelas</label>
                    <div class="select-wrapper">
                        <select name="jadwal_id" id="jadwal_id" class="form-control-custom" onchange="this.form.submit()">
                            <option value="">-- Tampilkan Semua Jadwal Sesi --</option>
                            @foreach($jadwal as $j)
                                <option value="{{ $j->id }}" {{ request('jadwal_id') == $j->id ? 'selected' : '' }}>
                                    {{ $j->praktikum->nama_praktikum }} - Kelas {{ $j->kelas->nama_kelas }} (Instruktur: {{ $j->instruktur->nama ?? '-' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                @if(request('jadwal_id'))
                    <div class="filter-item form-actions-filter" style="display: flex; align-items: flex-end; flex: 0 0 auto;">
                        <a href="{{ route('admin.absensi.index') }}" class="btn-reset" title="Tampilkan Semua Data">
                            <i class="fas fa-times-circle" style="margin-right: 0.3rem;"></i> Reset Filter
                        </a>
                    </div>
                @endif
            </div>
        </form>
    </div>

    {{-- Data Table Section --}}
    <div class="data-card">
        <div class="table-responsive">
            <table class="premium-table">
                <thead>
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th width="12%">Pertemuan</th>
                        <th width="18%">Jadwal & Waktu</th>
                        <th width="22%">Mata Praktikum</th>
                        <th width="10%">Kelas</th>
                        <th width="20%">Instruktur</th>
                        <th class="text-center" width="13%">Aksi Rekap</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sesi as $index => $s)
                        <tr class="table-row-hover">
                            <td class="text-center fw-bold text-muted">{{ $sesi->firstItem() + $index }}</td>
                            <td>
                                <span class="badge-meeting"><i class="fas fa-calendar-day text-primary" style="margin-right: 4px;"></i> Ke-{{ $s->pertemuan_ke }}</span>
                            </td>
                            <td>
                                <div class="time-info-modern">
                                    <span class="day-badge-modern"><i class="far fa-calendar-alt text-primary mr-1"></i> {{ $s->tanggal->format('d/m/Y') }}</span>
                                    <div class="time-range-modern mt-1">
                                        <i class="far fa-clock text-primary"></i> 
                                        <span>{{ substr($s->jam_mulai, 0, 5) }} WITA</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="praktikum-name fw-bold">{{ $s->jadwal->praktikum->nama_praktikum ?? '-' }}</span>
                            </td>
                            <td>
                                <span class="badge-class-modern">
                                    <i class="fas fa-users" style="margin-right: 4px;"></i> {{ $s->jadwal->kelas->nama_kelas ?? '-' }}
                                </span>
                            </td>
                            <td>
                                <div class="instructor-profile">
                                    <div class="avatar-circle-sm">
                                        {{ substr($s->jadwal->instruktur->nama ?? 'U', 0, 1) }}
                                    </div>
                                    <div class="instructor-name-sm">
                                        {{ $s->jadwal->instruktur->nama ?? '-' }}
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.absensi.show', $s->id) }}" class="btn-action view" title="Entry Nilai / Absen">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="empty-state">
                                    <div class="empty-state-icon">
                                        <i class="fas fa-clipboard-check"></i>
                                    </div>
                                    <h4>Belum Ada Data Sesi Praktikum</h4>
                                    <p class="text-muted">Gunakan filter untuk mencari data jadwal lain jika tersedia.</p>
                                    @if(request('jadwal_id'))
                                        <a href="{{ route('admin.absensi.index') }}" class="btn-create mt-3" style="display:inline-flex; border: 1px solid var(--border-color); color: var(--text-main); text-decoration: none;">
                                            <i class="fas fa-sync-alt mr-2"></i> Reset Filter
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($sesi->hasPages())
            <div class="pagination-wrapper mt-4">
                {{ $sesi->appends(request()->query())->links() }}
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    /* ========================================================
       PREMIUM INDEX PAGE DESIGN (ABSENSI - INDIGO THEME)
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

    body { background-color: #f1f5f9; font-family: 'Inter', sans-serif; }
    .main-content-wrapper { padding: 0 1.5rem 2rem 1.5rem; }

    /* Banner */
    .page-banner {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
        padding: 2.5rem 2rem 4rem 2rem; border-radius: 0 0 2rem 2rem;
        position: relative; overflow: hidden; margin-bottom: -2rem; margin-top: -1.5rem;
        margin-left: -1.5rem; margin-right: -1.5rem; box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.3);
    }
    .banner-bg { position: absolute; top: 0; left: 0; right: 0; bottom: 0; background-image: url('data:image/svg+xml,%3Csvg width="100" height="100" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"%3E%3Cpath d="M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3z" fill="%23ffffff" fill-opacity="0.05" fill-rule="evenodd"/%3E%3C/svg%3E'); }
    .banner-title { color: white; font-size: 1.8rem; font-weight: 800; margin: 0 0 0.5rem 0; letter-spacing: -0.025em; }
    .banner-subtitle { color: var(--primary-light); font-size: 0.95rem; margin: 0; opacity: 0.9; }

    .btn-custom { padding: 0.6rem 1.25rem; border-radius: 50px; font-weight: 600; display: inline-flex; align-items: center; gap: 0.5rem; text-decoration: none; transition: all 0.3s; font-size: 0.9rem; margin-top: 10px;}
    .btn-report { background: white; color: var(--primary-color); box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
    .btn-report:hover { background: var(--primary-light); transform: translateY(-2px); }

    /* Filter Card */
    .filter-card {
        background: white; border-radius: var(--radius-xl); padding: 1.5rem; margin-bottom: 2rem;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); position: relative; z-index: 20; border: 1px solid rgba(226, 232, 240, 0.8);
    }
    .filter-flex-container { display: flex; flex-wrap: wrap; gap: 1.5rem; align-items: flex-end; width: 100%; }
    .filter-item { flex: 1; max-width: 100%; }
    
    .form-label { display: block; font-weight: 600; color: var(--text-main); margin-bottom: 0.5rem; font-size: 0.9rem; }
    
    .select-wrapper { position: relative; background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-lg); overflow: hidden; transition: all 0.3s;}
    .select-wrapper::after { content: '\f107'; font-family: 'Font Awesome 5 Free'; font-weight: 900; position: absolute; right: 1rem; top: 50%; transform: translateY(-50%); color: var(--text-muted); pointer-events: none; transition: color 0.3s; }
    .select-wrapper select { appearance: none; width: 100%; border: none; background: transparent; padding: 0.8rem 2.5rem 0.8rem 1.25rem; font-size: 0.95rem; font-weight: 600; color: var(--text-main); cursor: pointer; }
    .select-wrapper select:focus { outline: none; background: white; }
    .select-wrapper:focus-within { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); }
    .select-wrapper:focus-within::after { color: var(--primary-color); }
    
    .btn-reset { background: #fee2e2; color: #ef4444; border: 1px solid #fecaca; padding: 0.8rem 1.25rem; border-radius: var(--radius-lg); font-weight: 600; cursor: pointer; transition: all 0.2s; display: inline-flex; align-items: center; justify-content: center; text-decoration: none;}
    .btn-reset:hover { background: #ef4444; color: white; transform: translateY(-2px); border-color: #ef4444;}

    /* Data Card & Premium Table */
    .data-card { background: white; border-radius: var(--radius-xl); overflow: hidden; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); border: 1px solid rgba(226, 232, 240, 0.8); padding: 0 0.5rem; }
    .premium-table { width: 100%; border-collapse: separate; border-spacing: 0; }
    .premium-table th { background: #fdfdfd; color: var(--text-muted); font-weight: 600; font-size: 0.85rem; text-transform: uppercase; letter-spacing: 0.05em; padding: 1.25rem 1rem; border-bottom: 2px solid var(--border-color); white-space: nowrap; }
    .premium-table td { padding: 1.25rem 1rem; vertical-align: middle; border-bottom: 1px solid var(--border-color); color: var(--text-main); }
    .premium-table th:first-child, .premium-table td:first-child { padding-left: 1.5rem; }
    .premium-table th:last-child, .premium-table td:last-child { padding-right: 1.5rem; }
    .table-row-hover { transition: background-color 0.2s; }
    .table-row-hover:hover { background-color: #f8fafc; }

    /* Custom Row Elements */
    .badge-meeting { background: var(--primary-light); color: var(--primary-dark); padding: 0.35rem 0.8rem; border-radius: 8px; font-weight: 700; font-size: 0.85rem; display: inline-block; white-space: nowrap; border: 1px solid #c7d2fe; }

    .time-info-modern { display: flex; flex-direction: column; gap: 0.3rem; align-items: flex-start; }
    .day-badge-modern { background: transparent; color: var(--text-main); font-size: 0.85rem; font-weight: 600; display: inline-block; white-space: nowrap;}
    .time-range-modern { color: var(--text-muted); font-size: 0.8rem; display: flex; align-items: center; gap: 0.35rem; font-weight: 500; white-space: nowrap;}
    
    .praktikum-name { font-weight: 700; color: var(--text-main); font-size: 0.9rem; line-height: 1.3;}
    
    .badge-class-modern { background: #f1f5f9; color: #475569; padding: 0.35rem 0.75rem; border-radius: 8px; font-size: 0.85rem; font-weight: 600; border: 1px solid #e2e8f0; display: inline-block; white-space: nowrap;}

    .instructor-profile { display: flex; align-items: center; gap: 0.75rem; }
    .avatar-circle-sm { width: 32px; height: 32px; border-radius: 50%; background: linear-gradient(135deg, #e0e7ff 0%, #c7d2fe 100%); color: var(--primary-dark); display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.9rem; flex-shrink: 0; box-shadow: 0 2px 5px rgba(0,0,0,0.05); }
    .instructor-name-sm { font-weight: 600; color: var(--text-main); font-size: 0.85rem; }

    /* Actions */
    .btn-action { display: inline-flex; align-items: center; justify-content: center; gap: 0.4rem; padding: 0.5rem 1rem; border-radius: 10px; border: none; cursor: pointer; transition: all 0.2s; font-size: 0.85rem; font-weight: 600; text-decoration: none;}
    .btn-action.view { background: var(--primary-light); color: var(--primary-color); border: 1px solid #c7d2fe; }
    .btn-action.view:hover { background: var(--primary-color); color: white; transform: translateY(-2px); }

    /* Empty State */
    .empty-state { text-align: center; padding: 3rem 1rem; }
    .empty-state-icon { font-size: 4rem; color: #cbd5e1; margin-bottom: 1.5rem; }
    .empty-state h4 { color: var(--text-main); font-weight: 700; margin-bottom: 0.5rem; }

    @media (max-width: 768px) {
        .page-banner .d-flex { flex-direction: column; gap: 1rem; align-items: flex-start !important; }
        .banner-actions { width: 100%; display: flex; }
        .btn-report { width: 100%; justify-content: center; }
        .filter-flex-container { flex-direction: column; gap: 1rem; align-items: stretch; }
        .form-actions-filter { align-items: stretch !important; }
        .btn-reset { width: 100%; }
        .premium-table td, .premium-table th { padding: 1rem; }
    }
</style>
@endpush
