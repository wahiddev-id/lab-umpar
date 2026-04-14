@extends('layouts.instruktur')

@section('title', 'Statistik Absensi')

@section('content')
<div class="ins-dashboard">
    {{-- Bagian Header Halaman --}}
    <div class="ins-page-header">
        <i class="fas fa-chart-pie ins-header-watermark"></i>
        <div class="ins-header-content">
            <h2 class="ins-header-title">
                <i class="fas fa-chart-pie"></i>
                Statistik Kehadiran
            </h2>
            <p class="ins-header-subtitle" style="margin-bottom: 0.5rem;">{{ $jadwal->praktikum->nama_praktikum ?? '-' }}</p>
            <p class="ins-header-subtitle">
                <span class="ins-badge-kelas" style="margin-right: 0.5rem;">Kelas {{ $jadwal->kelas->nama_kelas ?? '-' }}</span> 
                <span style="display: flex; align-items: center; gap: 0.4rem;">
                    <i class="fas fa-calendar-check" style="color: #6ee7b7; background:none; padding:0; font-size: 1rem; backdrop-filter:none;"></i> 
                    Total {{ $totalSessions }} Sesi
                </span>
            </p>
        </div>
    </div>

    {{-- Kartu Tabel Statistik --}}
    <div class="ins-table-card">
        <div class="ins-table-header">
            <h3><i class="fas fa-table"></i> Rekapitulasi Mahasiswa</h3>
            <span class="ins-participant-count">{{ count($statistik) }} Peserta</span>
        </div>
        
        <div class="ins-table-responsive">
            <table class="ins-table">
                <thead>
                    <tr>
                        <th width="5%" class="text-center">No</th>
                        <th width="35%">Mahasiswa</th>
                        <th width="10%" class="text-center">Hadir</th>
                        <th width="10%" class="text-center">Izin</th>
                        <th width="10%" class="text-center">Sakit</th>
                        <th width="10%" class="text-center">Alfa</th>
                        <th width="20%">Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($statistik as $s)
                    <tr>
                        <td class="text-center">
                            <span class="ins-number-badge">{{ $loop->iteration }}</span>
                        </td>
                        <td>
                            <div class="ins-user-info">
                                @if(isset($s['student']->peserta->user->avatar) && $s['student']->peserta->user->avatar)
                                    <img src="{{ Storage::url($s['student']->peserta->user->avatar) }}" alt="{{ $s['student']->peserta->user->nama }}" class="ins-user-avatar" style="object-fit: cover;">
                                @else
                                    <div class="ins-user-avatar">
                                        {{ strtoupper(substr($s['student']->peserta->user->nama ?? 'P', 0, 1)) }}
                                    </div>
                                @endif
                                <div class="ins-user-details">
                                    <span class="ins-user-name">{{ $s['student']->peserta->user->nama ?? '-' }}</span>
                                    <span class="ins-user-nim">{{ $s['student']->peserta->user->nim ?? '-' }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="ins-stat-badge stat-hadir">{{ $s['hadir'] }}</span>
                        </td>
                        <td class="text-center">
                            <span class="ins-stat-badge stat-izin">{{ $s['izin'] }}</span>
                        </td>
                        <td class="text-center">
                            <span class="ins-stat-badge stat-sakit">{{ $s['sakit'] }}</span>
                        </td>
                        <td class="text-center">
                            <span class="ins-stat-badge stat-alfa">{{ $s['alfa'] }}</span>
                        </td>
                        <td>
                            <div class="ins-progress-wrapper">
                                <div class="ins-progress-info">
                                    <span class="ins-progress-percentage">{{ $s['percentage'] }}%</span>
                                    <span class="ins-progress-icon">
                                        @if($s['percentage'] <= 20)
                                            <i class="fas fa-exclamation-circle" style="color: #ef4444;" title="Kehadiran Sangat Kurang (&le; 20%)"></i>
                                        @elseif($s['percentage'] <= 40)
                                            <i class="fas fa-exclamation-triangle" style="color: #f59e0b;" title="Kehadiran Kurang (&le; 40%)"></i>
                                        @elseif($s['percentage'] < 80)
                                            <i class="fas fa-info-circle" style="color: #0ea5e9;" title="Kehadiran Cukup (&lt; 80%)"></i>
                                        @else
                                            <i class="fas fa-check-circle" style="color: #10b981;" title="Kehadiran Baik (&ge; 80%)"></i>
                                        @endif
                                    </span>
                                </div>
                                <div class="ins-progress-bar-bg">
                                    @php
                                        $gradient = 'linear-gradient(90deg, #10b981, #34d399)'; // Hadir hijau bagus
                                        if($s['percentage'] <= 20) $gradient = 'linear-gradient(90deg, #ef4444, #f87171)';
                                        elseif($s['percentage'] <= 40) $gradient = 'linear-gradient(90deg, #f59e0b, #fbbf24)';
                                        elseif($s['percentage'] < 80) $gradient = 'linear-gradient(90deg, #3b82f6, #60a5fa)';
                                    @endphp
                                    <div class="ins-progress-bar-fill" style="width: {{ $s['percentage'] }}%; background: {{ $gradient }};"></div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="ins-empty-state">
                                <i class="fas fa-folder-open"></i>
                                <p>Belum ada data mahasiswa untuk kelas dan praktikum ini.</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Tombol Kembali --}}
    <div class="ins-action-bar">
        <a href="{{ route('instruktur.absensi.sesi', $jadwal) }}" class="ins-btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Sesi
        </a>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* ===================================================
       HALAMAN STATISTIK — TEMA EMERALD GREEN NAVY-TEAL
       =================================================== */

    .ins-dashboard {
        color: #1e293b;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* -------- HEADER HALAMAN -------- */
    .ins-page-header {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 20px;
        padding: 2rem 2.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
        position: relative;
        overflow: hidden;
        border: 1px solid #059669;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(16, 185, 129, 0.25);
    }

    .ins-page-header::before {
        content: '';
        position: absolute;
        top: -50px;
        right: -50px;
        width: 250px;
        height: 250px;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
        border-radius: 50%;
        pointer-events: none;
        z-index: 1;
    }

    .ins-page-header::after {
        content: '';
        position: absolute;
        top: 0; right: 0; bottom: 0; left: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.12) 1.5px, transparent 1.5px);
        background-size: 20px 20px;
        z-index: 1;
        pointer-events: none;
    }

    .ins-header-watermark {
        position: absolute;
        right: 5%;
        bottom: -30%;
        font-size: 14rem;
        color: rgba(255, 255, 255, 0.08);
        transform: rotate(-10deg);
        z-index: 1;
        pointer-events: none;
    }

    .ins-header-content {
        position: relative;
        z-index: 2;
    }

    .ins-header-title {
        font-size: 1.5rem;
        font-weight: 800;
        color: #ffffff;
        margin: 0 0 0.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .ins-header-title i {
        background: rgba(255, 255, 255, 0.2);
        padding: 0.6rem;
        border-radius: 12px;
        font-size: 1.25rem;
        backdrop-filter: blur(4px);
    }

    .ins-header-subtitle {
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.95rem;
        margin: 0;
        font-weight: 500;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
    }

    .ins-badge-kelas {
        background: #f59e0b;
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 8px;
        font-weight: 800;
        font-size: 0.85rem;
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.4);
        border: 1px solid #d97706;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* -------- TABEL STATISTIK -------- */
    .ins-table-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
        border: 1px solid #f1f5f9;
        overflow: hidden;
        margin-bottom: 2rem;
    }

    .ins-table-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.25rem 1.5rem;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e2e8f0;
    }

    .ins-table-header h3 {
        font-size: 1.1rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }

    .ins-table-header h3 i {
        color: #10b981;
    }

    .ins-participant-count {
        font-size: 0.8rem;
        font-weight: 700;
        background: #e2e8f0;
        color: #475569;
        padding: 0.3rem 0.8rem;
        border-radius: 8px;
    }

    .ins-table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .ins-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0;
    }

    .ins-table th {
        background: #ffffff;
        padding: 1rem 1.2rem;
        text-align: left;
        font-weight: 700;
        font-size: 0.85rem;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #f1f5f9;
        white-space: nowrap;
    }

    .ins-table th.text-center {
        text-align: center;
    }

    .ins-table td {
        padding: 1.2rem;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
        background: #ffffff;
        transition: background-color 0.2s;
    }

    .ins-table tbody tr:hover td {
        background: #f8fafc;
    }

    .ins-table tbody tr:last-child td {
        border-bottom: none;
    }
    
    .text-center {
        text-align: center;
    }

    /* User Info di Tabel */
    .ins-number-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        background: #f1f5f9;
        color: #475569;
        border-radius: 8px;
        font-weight: 700;
        font-size: 0.85rem;
    }

    .ins-user-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .ins-user-avatar {
        width: 42px;
        height: 42px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 800;
        font-size: 0.95rem;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2);
    }

    .ins-user-details {
        display: flex;
        flex-direction: column;
    }

    .ins-user-name {
        font-weight: 700;
        color: #0f172a;
        font-size: 0.95rem;
        margin-bottom: 0.1rem;
    }

    .ins-user-nim {
        font-size: 0.8rem;
        font-weight: 500;
        color: #64748b;
    }

    /* Stat Badges */
    .ins-stat-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        border-radius: 10px;
        font-weight: 700;
        font-size: 0.9rem;
    }

    .stat-hadir { background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }
    .stat-izin { background: #fef9c3; color: #854d0e; border: 1px solid #fef08a; }
    .stat-sakit { background: #e0f2fe; color: #075985; border: 1px solid #bae6fd; }
    .stat-alfa { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }

    /* Progress Bar */
    .ins-progress-wrapper {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        min-width: 150px;
    }

    .ins-progress-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .ins-progress-percentage {
        font-size: 0.85rem;
        font-weight: 800;
        color: #334155;
    }
    
    .ins-progress-icon {
        font-size: 0.9rem;
    }

    .ins-progress-bar-bg {
        height: 8px;
        background: #e2e8f0;
        border-radius: 9999px;
        overflow: hidden;
    }

    .ins-progress-bar-fill {
        height: 100%;
        border-radius: 9999px;
        transition: width 0.8s cubic-bezier(0.4, 0, 0.2, 1);
    }

    /* Keadaan Kosong */
    .ins-empty-state {
        text-align: center;
        padding: 3rem 1rem;
        color: #94a3b8;
    }

    .ins-empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        color: #cbd5e1;
    }

    .ins-empty-state p {
        font-size: 0.95rem;
        font-weight: 500;
        margin: 0;
    }

    /* Tombol Aksi Bawah */
    .ins-action-bar {
        display: flex;
        justify-content: flex-start;
        margin-top: 1.5rem;
    }

    .ins-btn-back {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        background: #f1f5f9;
        color: #475569;
        padding: 0.8rem 1.5rem;
        border-radius: 10px;
        font-size: 0.95rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s;
    }

    .ins-btn-back:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    /* -------- RESPONSIVE -------- */
    @media (max-width: 768px) {
        .ins-page-header {
            padding: 1.5rem;
        }

        .ins-header-title {
            font-size: 1.25rem;
            gap: 0.5rem;
        }

        .ins-header-title i {
            font-size: 1.1rem;
            padding: 0.4rem;
            border-radius: 10px;
        }

        .ins-header-subtitle {
            font-size: 0.8rem;
        }

        .ins-badge-kelas {
            font-size: 0.75rem;
            padding: 0.2rem 0.55rem;
        }

        .ins-header-watermark {
            font-size: 8rem;
        }

        .ins-table-responsive {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .ins-table-header {
            flex-direction: column;
            align-items: center;
            text-align: center;
            gap: 0.75rem;
            padding: 1rem;
        }

        .ins-table-header h3 {
            font-size: 1.05rem;
            justify-content: center;
        }
        
        .ins-action-bar .ins-btn-back {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush
