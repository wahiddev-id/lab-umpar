@extends('layouts.admin')

@section('title', 'Detail Absensi & Sesi')

@section('content')
<div class="main-content-wrapper">
    <!-- Header Banner -->
    <div class="page-banner">
        <div class="banner-bg"></div>
        <div class="banner-content">
            <div class="d-flex justify-content-between align-items-center relative z-10" style="display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 10;">
                <div>
                    <h2 class="banner-title">Detail Sesi Pertemuan</h2>
                    <p class="banner-subtitle">Informasi lengkap jadwal kelas dan daftar kehadiran (absensi) mahasiswa.</p>
                </div>
                <div class="banner-actions">
                    <a href="{{ route('admin.absensi.index') }}" class="btn-custom btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali ke Jadwal
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="content-container">
        
        <!-- Premium Info Grid -->
        <div class="info-overview-card mb-4" style="margin-bottom: 2rem;">
            <div class="info-overview-header">
                <h3><i class="fas fa-info-circle text-primary" style="margin-right: 0.5rem;"></i> Informasi Sesi Kelas</h3>
                <span class="badge-meeting-large">Pertemuan Ke-{{ $sesi->pertemuan_ke }}</span>
            </div>
            <div class="info-grid-modern">
                <div class="info-item-modern">
                    <div class="info-icon"><i class="fas fa-flask"></i></div>
                    <div class="info-text">
                        <span class="info-label">Mata Praktikum</span>
                        <strong class="info-value text-primary">{{ $sesi->jadwal->praktikum->nama_praktikum ?? '-' }}</strong>
                    </div>
                </div>
                
                <div class="info-item-modern">
                    <div class="info-icon"><i class="fas fa-users-class"></i></div>
                    <div class="info-text">
                        <span class="info-label">Pilihan Kelas</span>
                        <strong class="info-value">{{ $sesi->jadwal->kelas->nama_kelas ?? '-' }}</strong>
                    </div>
                </div>

                <div class="info-item-modern">
                    <div class="info-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                    <div class="info-text">
                        <span class="info-label">Instruktur</span>
                        <strong class="info-value">{{ $sesi->jadwal->instruktur->nama ?? '-' }}</strong>
                    </div>
                </div>

                <div class="info-item-modern">
                    <div class="info-icon"><i class="fas fa-calendar-day"></i></div>
                    <div class="info-text">
                        <span class="info-label">Tanggal Pelaksanaan</span>
                        <strong class="info-value">{{ $sesi->tanggal->format('d F Y') }}</strong>
                    </div>
                </div>

                <div class="info-item-modern full-width">
                    <div class="info-icon highlight"><i class="fas fa-book-open"></i></div>
                    <div class="info-text">
                        <span class="info-label">Materi Pembahasan</span>
                        <strong class="info-value text-dark">{{ $sesi->materi ?? '-' }}</strong>
                    </div>
                </div>
            </div>
        </div>

        <!-- Attendance Table Card -->
        <div class="data-card">
            <div class="card-header-modern" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
                <h3><i class="fas fa-clipboard-user text-primary" style="margin-right: 0.5rem;"></i> Daftar Hadir Mahasiswa</h3>
                <div class="stats-pill-container">
                    <div class="stat-pill success" title="Total Hadir">
                        <i class="fas fa-check-circle"></i> Hadir: <strong>{{ collect($absensi)->where('status', 'Hadir')->count() }}</strong>
                    </div>
                    <div class="stat-pill warning" title="Total Izin">
                        <i class="fas fa-clock"></i> Izin: <strong>{{ collect($absensi)->where('status', 'Izin')->count() }}</strong>
                    </div>
                    <div class="stat-pill danger" title="Total Alpha">
                        <i class="fas fa-times-circle"></i> Alpha: <strong>{{ collect($absensi)->where('status', 'Alpha')->count() }}</strong>
                    </div>
                </div>
            </div>
            
            <div class="card-body-modern p-0">
                <div class="table-responsive">
                    <table class="premium-table-slim">
                        <thead>
                            <tr>
                                <th class="text-center" width="5%">No</th>
                                <th width="20%">No. Induk (NIM)</th>
                                <th width="50%">Nama Mahasiswa</th>
                                <th width="25%" class="text-center">Status Kehadiran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendaftaran as $index => $p)
                                <tr class="table-row-hover">
                                    <td class="text-center fw-bold text-muted">{{ $index + 1 }}</td>
                                    <td>
                                        <span class="badge-nim"><i class="fas fa-id-card" style="margin-right: 4px;"></i> {{ $p->peserta->nim ?? '-' }}</span>
                                    </td>
                                    <td>
                                        <span class="student-name fw-bold">{{ $p->peserta->nama ?? '-' }}</span>
                                    </td>
                                    <td class="text-center">
                                        @php
                                            $status = $absensi[$p->id] ?? null;
                                        @endphp
                                        @if($status === 'Hadir')
                                            <span class="status-badge-modern success"><i class="fas fa-check"></i> Hadir</span>
                                        @elseif($status === 'Izin')
                                            <span class="status-badge-modern warning"><i class="fas fa-user-clock"></i> Izin</span>
                                        @elseif($status === 'Alpha')
                                            <span class="status-badge-modern danger"><i class="fas fa-times"></i> Alpha</span>
                                        @else
                                            <span class="status-badge-modern pending"><i class="fas fa-minus"></i> Belum Absen</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <div class="empty-state">
                                            <div class="empty-state-icon">
                                                <i class="fas fa-users-slash"></i>
                                            </div>
                                            <h4>Belum Ada Peserta</h4>
                                            <p class="text-muted">Tidak ada mahasiswa yang terdaftar pada kelas ini.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('styles')
<style>
    /* ========================================================
       PREMIUM SHOW DESIGN (ABSENSI - INDIGO)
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
    
    /* Info Overview Card */
    .info-overview-card {
        background: white; border-radius: var(--radius-xl); padding: 2rem;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); border: 1px solid rgba(226, 232, 240, 0.8);
    }
    
    .info-overview-header {
        display: flex; justify-content: space-between; align-items: center;
        padding-bottom: 1.5rem; border-bottom: 1px dashed var(--border-color); margin-bottom: 1.5rem; flex-wrap: wrap; gap: 1rem;
    }
    
    .info-overview-header h3 { font-size: 1.25rem; font-weight: 800; color: var(--text-main); margin: 0; }
    
    .badge-meeting-large { background: linear-gradient(135deg, var(--primary-color) 0%, #6366f1 100%); color: white; padding: 0.5rem 1.25rem; border-radius: 50px; font-weight: 700; font-size: 0.95rem; box-shadow: 0 4px 6px rgba(79, 70, 229, 0.2); }

    .info-grid-modern { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 1.5rem; }
    .info-grid-modern .full-width { grid-column: 1 / -1; }
    
    .info-item-modern { display: flex; align-items: center; gap: 1rem; background: #f8fafc; padding: 1rem 1.25rem; border-radius: var(--radius-lg); border: 1px solid transparent; transition: all 0.2s;}
    .info-item-modern:hover { background: white; border-color: var(--primary-light); box-shadow: 0 4px 12px rgba(79, 70, 229, 0.05); transform: translateY(-2px); }
    
    .info-icon { width: 44px; height: 44px; background: white; color: var(--text-muted); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.25rem; box-shadow: 0 2px 4px rgba(0,0,0,0.05); }
    .info-icon.highlight { color: var(--primary-color); background: var(--primary-light); }
    
    .info-text { display: flex; flex-direction: column; gap: 0.2rem; }
    .info-label { font-size: 0.75rem; color: var(--text-muted); font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; }
    .info-value { font-size: 1.05rem; font-weight: 600; color: var(--text-main); }
    
    .text-primary { color: var(--primary-color) !important; }

    /* Data Card & Premium Table */
    .data-card { background: white; border-radius: var(--radius-xl); overflow: hidden; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05); border: 1px solid rgba(226, 232, 240, 0.8); }
    
    .card-header-modern { padding: 1.5rem; background: #fdfdfd; border-bottom: 1px solid var(--border-color); }
    .card-header-modern h3 { font-size: 1.15rem; font-weight: 800; color: var(--text-main); margin: 0; }
    
    .stats-pill-container { display: flex; gap: 0.75rem; flex-wrap: wrap; }
    .stat-pill { display: flex; align-items: center; gap: 0.4rem; padding: 0.4rem 1rem; border-radius: 50px; font-size: 0.85rem; }
    .stat-pill strong { font-size: 1rem; margin-left: 0.25rem; }
    .stat-pill.success { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .stat-pill.warning { background: #fef9c3; color: #854d0e; border: 1px solid #fde047; }
    .stat-pill.danger { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

    .premium-table-slim { width: 100%; border-collapse: separate; border-spacing: 0; }
    .premium-table-slim th { background: transparent; color: var(--text-muted); font-weight: 700; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; padding: 1rem 1.5rem; border-bottom: 2px solid var(--border-color); white-space: nowrap; }
    .premium-table-slim td { padding: 1rem 1.5rem; vertical-align: middle; border-bottom: 1px solid #f1f5f9; color: var(--text-main); }
    .table-row-hover { transition: background-color 0.2s; }
    .table-row-hover:hover { background-color: #f8fafc; }

    .badge-nim { background: #f1f5f9; color: #475569; padding: 0.3rem 0.75rem; border-radius: 8px; font-family: monospace; font-size: 0.9rem; border: 1px solid #e2e8f0; font-weight: 600; display: inline-block; white-space: nowrap;}
    .student-name { font-size: 0.95rem; color: var(--text-main); }

    .status-badge-modern { display: inline-flex; align-items: center; gap: 0.35rem; padding: 0.35rem 0.85rem; border-radius: 50px; font-size: 0.85rem; font-weight: 700; white-space: nowrap;}
    .status-badge-modern.success { background: #ecfdf5; color: #059669; border: 1px solid #a7f3d0; }
    .status-badge-modern.warning { background: #fffbeb; color: #d97706; border: 1px solid #fde68a; }
    .status-badge-modern.danger { background: #fef2f2; color: #dc2626; border: 1px solid #fecaca; }
    .status-badge-modern.pending { background: #f1f5f9; color: #64748b; border: 1px solid #e2e8f0; }

    /* Empty State */
    .empty-state { text-align: center; padding: 2rem 1rem; }
    .empty-state-icon { font-size: 3.5rem; color: #cbd5e1; margin-bottom: 1rem; }
    .empty-state h4 { color: var(--text-main); font-weight: 700; margin-bottom: 0.5rem; }

    /* Responsive */
    @media (max-width: 768px) {
        .page-banner .d-flex { flex-direction: column; gap: 1rem; align-items: flex-start !important; }
        .banner-actions { width: 100%; display: flex; }
        .btn-back { width: 100%; justify-content: center; }
        .info-overview-header { flex-direction: column; align-items: flex-start; }
        .stats-pill-container { width: 100%; display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 0.5rem; }
        .stat-pill { justify-content: center; padding: 0.4rem; font-size: 0.75rem; }
        .stat-pill strong { font-size: 0.9rem; }
        .premium-table-slim th, .premium-table-slim td { padding: 1rem 0.75rem; }
    }
</style>
@endpush
