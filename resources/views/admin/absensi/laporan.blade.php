@extends('layouts.admin')

@section('title', 'Laporan Rekap Absensi')

@section('content')
<div class="main-content-wrapper">
    <!-- Header Banner -->
    <div class="page-banner">
        <div class="banner-bg"></div>
        <div class="banner-content">
            <div class="d-flex justify-content-between align-items-center relative z-10" style="display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 10;">
                <div>
                    <h2 class="banner-title">Laporan Rekapitulasi Hadir</h2>
                    <p class="banner-subtitle">Tinjau persentase kehadiran peserta untuk setiap jadwal kelas dan ekspor hasilnya.</p>
                </div>
                <div class="banner-actions">
                    <a href="{{ route('admin.absensi.index') }}" class="btn-custom btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali ke Absensi
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="content-container">
        
        <!-- Filter Card -->
        <div class="filter-card">
            <form action="{{ route('admin.absensi.laporan') }}" method="GET" class="filter-form">
                <div class="filter-flex-container">
                    <div class="filter-item search-item">
                        <label class="form-label" for="jadwal_id"><i class="fas fa-book-open text-primary"></i> Pilih Jadwal Praktikum</label>
                        <div class="select-wrapper-search">
                            <select name="jadwal_id" id="jadwal_id" class="form-control-custom" required>
                                <option value="">-- Pilih Jadwal Kelas --</option>
                                @foreach($jadwal as $j)
                                    <option value="{{ $j->id }}" {{ request('jadwal_id') == $j->id ? 'selected' : '' }}>
                                        {{ $j->praktikum->nama_praktikum }} - Kelas {{ $j->kelas->nama_kelas }} (Oleh: {{ $j->instruktur->nama ?? '-' }})
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn-search">
                                <i class="fas fa-search"></i> Tampilkan
                            </button>
                        </div>
                    </div>

                    @if(request('jadwal_id'))
                        <div class="filter-item form-actions-export">
                            <div class="export-group">
                                <a href="{{ route('admin.absensi.export', ['jadwal_id' => request('jadwal_id')]) }}" class="btn-export-excel" title="Download Excel">
                                    <i class="fas fa-file-excel"></i>
                                </a>
                                <a href="{{ route('admin.absensi.pdf', ['jadwal_id' => request('jadwal_id')]) }}" class="btn-export-pdf" target="_blank" title="Cetak PDF">
                                    <i class="fas fa-file-pdf"></i>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </form>
        </div>

        <!-- Data Card -->
        <div class="data-card">
            @if(request('jadwal_id') && count($data) > 0)
                <div class="card-header-modern">
                    <h3><i class="fas fa-chart-pie text-primary" style="margin-right: 0.5rem;"></i> Hasil Rekapitulasi</h3>
                    @php
                        $selectedJadwal = $jadwal->find(request('jadwal_id'));
                        $totalSesi = $selectedJadwal ? $selectedJadwal->sesi->count() : 1;
                    @endphp
                    <span class="badge-info-top">Total <strong>{{ $totalSesi }}</strong> Sesi Pertemuan Dihitung</span>
                </div>
                
                <div class="card-body-modern p-0">
                    <div class="table-responsive">
                        <table class="premium-table-slim">
                            <thead>
                                <tr>
                                    <th class="text-center" width="5%">No</th>
                                    <th width="15%">No. Induk (NIM)</th>
                                    <th width="35%">Nama Mahasiswa</th>
                                    <th class="text-center" width="15%">Total Kehadiran</th>
                                    <th width="30%">Persentase Kehadiran</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $index => $d)
                                    <tr class="table-row-hover">
                                        <td class="text-center fw-bold text-muted">{{ $index + 1 }}</td>
                                        <td>
                                            <span class="badge-nim"><i class="fas fa-id-card text-muted" style="margin-right: 4px;"></i> {{ $d['peserta']->nim ?? '-' }}</span>
                                        </td>
                                        <td>
                                            <span class="student-name fw-bold">{{ $d['peserta']->nama ?? '-' }}</span>
                                        </td>
                                        <td class="text-center">
                                            <div class="attendance-count">
                                                <span class="count-value text-primary">{{ $d['total_hadir'] }}</span>
                                                <span class="count-divider">/</span>
                                                <span class="count-total">{{ $totalSesi }} Sesi</span>
                                            </div>
                                        </td>
                                        <td>
                                            @php
                                                $percentage = $totalSesi > 0 ? round(($d['total_hadir'] / $totalSesi) * 100) : 0;
                                            @endphp
                                            <div class="progress-bar-wrapper">
                                                <span class="progress-text fw-bold">{{ $percentage }}%</span>
                                                <div class="progress-track">
                                                    <div class="progress-fill {{ $percentage >= 75 ? 'success' : ($percentage >= 50 ? 'warning' : 'danger') }}" 
                                                         style="width: {{ $percentage }}%">
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                
            @elseif(request('jadwal_id'))
                <div class="empty-state">
                    <div class="empty-state-icon">
                        <i class="fas fa-file-invoice"></i>
                    </div>
                    <h4>Belum Ada Data Sesi/Absen</h4>
                    <p class="text-muted">Jadwal yang Anda pilih belum memiliki rekap kehadiran peserta.</p>
                </div>
            @else
                <div class="empty-state main-empty">
                    <div class="empty-state-icon animated-float">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <h4>Pilih Jadwal Terlebih Dahulu</h4>
                    <p class="text-muted">Silahkan gunakan menu filter di atas untuk menetapkan jadwal yang ingin Anda lihat laporannya.</p>
                </div>
            @endif
        </div>

    </div>
</div>
@endsection

@push('styles')
<style>
    /* ========================================================
       PREMIUM REPORT PAGE DESIGN (ABSENSI LAPORAN - INDIGO)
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

    .main-content-wrapper { padding: 0 0 2rem 0; }

    /* Banner Styles */
    .page-banner {
        background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-color) 100%);
        padding: 3rem 2rem 5rem 2rem; border-radius: 0 0 2rem 2rem; position: relative;
        overflow: hidden; margin-bottom: -3rem; box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.3);
    }

    .banner-bg {
        position: absolute; top: 0; left: 0; right: 0; bottom: 0;
        background-image: url('data:image/svg+xml,%3Csvg width="100" height="100" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg"%3E%3Cpath d="M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3z" fill="%23ffffff" fill-opacity="0.05" fill-rule="evenodd"/%3E%3C/svg%3E');
    }

    .banner-title { color: white; font-size: 2rem; font-weight: 800; margin: 0 0 0.5rem 0; letter-spacing: -0.025em; }
    .banner-subtitle { color: var(--primary-light); font-size: 1rem; margin: 0; opacity: 0.9; }

    .btn-custom {
        padding: 0.6rem 1.25rem; border-radius: 50px; font-weight: 600; display: inline-flex;
        align-items: center; gap: 0.5rem; text-decoration: none; transition: all 0.3s; font-size: 0.9rem;
    }
    
    .btn-back { background: rgba(255, 255, 255, 0.2); color: white; border: 1px solid rgba(255, 255, 255, 0.1); backdrop-filter: blur(4px); }
    .btn-back:hover { background: white; color: var(--primary-color); transform: translateY(-2px); }

    /* Layout */
    .content-container { padding: 0 1.5rem; max-width: 1200px; margin: 0 auto; position: relative; z-index: 20; }
    
    /* Filter Card */
    .filter-card {
        background: white; border-radius: var(--radius-xl); padding: 1.5rem 2rem; margin-bottom: 2rem;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); border: 1px solid rgba(226, 232, 240, 0.8);
    }
    .filter-flex-container { display: flex; flex-wrap: wrap; gap: 1.5rem; align-items: flex-end; width: 100%; }
    .filter-item { flex: 1; min-width: 250px; }
    .search-item { flex: 3; }
    
    .form-label { display: block; font-weight: 600; color: var(--text-main); margin-bottom: 0.5rem; font-size: 0.9rem; }
    
    .select-wrapper-search { display: flex; align-items: center; background: #f8fafc; border: 1px solid var(--border-color); border-radius: var(--radius-lg); overflow: hidden; transition: all 0.3s;}
    .select-wrapper-search:focus-within { border-color: var(--primary-color); box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1); background: white; }
    
    .form-control-custom { flex: 1; border: none; background: transparent; padding: 0.8rem 1rem; font-size: 0.95rem; font-weight: 600; color: var(--text-main); cursor: pointer; appearance: none; }
    .form-control-custom:focus { outline: none; }
    
    .btn-search { background: var(--primary-color); color: white; border: none; padding: 0 1.5rem; height: 100%; font-weight: 600; cursor: pointer; transition: all 0.2s; display: flex; align-items: center; justify-content: center; gap: 0.5rem; border-left: 1px solid rgba(255,255,255,0.1); }
    .btn-search:hover { background: var(--primary-dark); }
    
    /* Export Actions */
    .form-actions-export { display: flex; align-items: flex-end; justify-content: flex-end; flex: 1; }
    .export-group { display: flex; gap: 0.75rem; }
    .btn-export-excel { background: #ecfdf5; color: #10b981; border: 1px solid #a7f3d0; width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; transition: all 0.2s; box-shadow: 0 2px 4px rgba(16, 185, 129, 0.1); text-decoration: none;}
    .btn-export-excel:hover { background: #10b981; color: white; transform: translateY(-2px); box-shadow: 0 6px 12px rgba(16, 185, 129, 0.2); }
    
    .btn-export-pdf { background: #fef2f2; color: #ef4444; border: 1px solid #fecaca; width: 44px; height: 44px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; transition: all 0.2s; box-shadow: 0 2px 4px rgba(239, 68, 68, 0.1); text-decoration: none;}
    .btn-export-pdf:hover { background: #ef4444; color: white; transform: translateY(-2px); box-shadow: 0 6px 12px rgba(239, 68, 68, 0.2); }

    /* Data Card & Premium Table */
    .data-card { background: white; border-radius: var(--radius-xl); overflow: hidden; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); border: 1px solid rgba(226, 232, 240, 0.8); }
    
    .card-header-modern { padding: 1.5rem; background: #fdfdfd; border-bottom: 1px solid var(--border-color); display: flex; justify-content: space-between; align-items: center; }
    .card-header-modern h3 { font-size: 1.15rem; font-weight: 800; color: var(--text-main); margin: 0; }
    .badge-info-top { background: var(--primary-light); color: var(--primary-dark); padding: 0.35rem 1rem; border-radius: 50px; font-weight: 600; font-size: 0.85rem; }

    .premium-table-slim { width: 100%; border-collapse: separate; border-spacing: 0; }
    .premium-table-slim th { background: transparent; color: var(--text-muted); font-weight: 700; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; padding: 1rem 1.5rem; border-bottom: 2px solid var(--border-color); white-space: nowrap; }
    .premium-table-slim td { padding: 1.25rem 1.5rem; vertical-align: middle; border-bottom: 1px solid #f1f5f9; color: var(--text-main); }
    .table-row-hover { transition: background-color 0.2s; }
    .table-row-hover:hover { background-color: #f8fafc; }

    .badge-nim { background: #f1f5f9; color: #475569; padding: 0.3rem 0.75rem; border-radius: 8px; font-family: monospace; font-size: 0.9rem; border: 1px solid #e2e8f0; font-weight: 600; display: inline-block; white-space: nowrap;}
    .student-name { font-size: 0.95rem; color: var(--text-main); }

    .attendance-count { display: inline-flex; align-items: center; background: #f8fafc; border: 1px solid var(--border-color); padding: 0.35rem 0.75rem; border-radius: 8px; }
    .count-value { font-weight: 800; font-size: 1.05rem; }
    .count-divider { margin: 0 0.35rem; color: #cbd5e1; font-weight: 600;}
    .count-total { font-weight: 600; color: var(--text-muted); font-size: 0.85rem;}

    /* Progress Bar */
    .progress-bar-wrapper { display: flex; align-items: center; gap: 1rem; }
    .progress-text { font-size: 0.95rem; color: var(--text-main); min-width: 45px; }
    
    .progress-track { flex: 1; height: 8px; background: #f1f5f9; border-radius: 50px; overflow: hidden; box-shadow: inset 0 1px 2px rgba(0,0,0,0.05); }
    .progress-fill { height: 100%; border-radius: 50px; transition: width 1s cubic-bezier(0.4, 0, 0.2, 1); }
    .progress-fill.success { background: linear-gradient(90deg, #10b981, #059669); }
    .progress-fill.warning { background: linear-gradient(90deg, #f59e0b, #d97706); }
    .progress-fill.danger { background: linear-gradient(90deg, #ef4444, #dc2626); }

    /* Empty State */
    .empty-state { text-align: center; padding: 4rem 1rem; }
    .main-empty { padding: 5rem 1rem; }
    .empty-state-icon { font-size: 4rem; color: #cbd5e1; margin-bottom: 1.5rem; text-shadow: 0 4px 10px rgba(0,0,0,0.05);}
    .empty-state h4 { color: var(--text-main); font-weight: 700; margin-bottom: 0.5rem; }
    
    .animated-float { animation: float 3s ease-in-out infinite; }
    @keyframes float { 0% { transform: translateY(0px); } 50% { transform: translateY(-10px); } 100% { transform: translateY(0px); } }

    /* Responsive */
    @media (max-width: 768px) {
        .page-banner .d-flex { flex-direction: column; gap: 1rem; align-items: flex-start !important; }
        .banner-actions { width: 100%; display: flex; }
        .btn-back { width: 100%; justify-content: center; }
        
        .filter-flex-container { flex-direction: column; gap: 1rem; }
        .filter-item { width: 100%; min-width: 100%; }
        .select-wrapper-search { flex-direction: column; }
        .select-wrapper-search select { width: 100%; padding: 1rem; border-bottom: 1px solid var(--border-color); border-radius: 0; }
        .btn-search { width: 100%; padding: 1rem; border-radius: 0; }
        .form-actions-export { align-items: center; justify-content: center; }
        
        .card-header-modern { flex-direction: column; gap: 1rem; align-items: stretch; text-align: center; }
        .badge-info-top { align-self: center; }
        
        .premium-table-slim th, .premium-table-slim td { padding: 1rem 0.75rem; }
        .progress-bar-wrapper { flex-direction: column; align-items: flex-start; gap: 0.5rem; }
        .progress-track { width: 100%; }
    }
</style>
@endpush
