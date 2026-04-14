@extends('layouts.instruktur')

@section('title', 'Sesi Pertemuan')

@section('content')
<div class="ins-dashboard">
    {{-- Bagian Header Halaman --}}
    <div class="ins-page-header">
        <i class="fas fa-chalkboard-teacher ins-header-watermark"></i>
        <div class="ins-header-content">
            <h2 class="ins-header-title">
                <i class="fas fa-flask"></i>
                {{ $jadwal->mata_kuliah ?? '-' }}
            </h2>
            <p class="ins-header-subtitle" style="margin-bottom: 0.5rem;">{{ $jadwal->praktikum->nama_praktikum ?? '-' }}</p>
            <p class="ins-header-subtitle">
                <span class="ins-badge-kelas" style="margin-right: 0.5rem;">Kelas {{ $jadwal->kelas->nama_kelas ?? '-' }}</span> 
                <i class="fas fa-clock" style="margin: 0 0.4rem 0 0; background:none; padding:0; font-size: 0.9em; backdrop-filter:none;"></i> {{ $jadwal->hari }}, {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
            </p>
        </div>
        
        <div class="ins-header-actions">
            <a href="{{ route('instruktur.absensi.statistik', $jadwal) }}" class="ins-btn-outline-white">
                <i class="fas fa-chart-pie"></i> Statistik
            </a>
            <a href="{{ route('instruktur.absensi.create-sesi', $jadwal) }}" class="ins-btn-white">
                <i class="fas fa-plus"></i>
                Tambah Sesi
            </a>
        </div>
    </div>

    {{-- Daftar Sesi Pertemuan --}}
    <div class="ins-classes-section" style="margin-top: 2rem;">
        <div class="ins-section-title">
            <h3><i class="fas fa-list-ul"></i> Daftar Sesi Pertemuan</h3>
            <span class="ins-class-count">{{ $jadwal->sesi ? $jadwal->sesi->count() : 0 }} Sesi</span>
        </div>

        @if($jadwal->sesi && $jadwal->sesi->count() > 0)
        <div class="ins-classes-list">
            @foreach($jadwal->sesi->sortBy('pertemuan_ke') as $sesi)
            <div class="ins-class-row">
                <div class="ins-row-left" style="flex: 1;">
                    <div class="ins-row-icon" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white;">
                        <span>{{ $sesi->pertemuan_ke }}</span>
                    </div>
                    <div class="ins-row-info">
                        <h4>Pertemuan {{ $sesi->pertemuan_ke }}</h4>
                        <p>
                            <span style="color: #475569; font-weight: 500;">{{ \Carbon\Carbon::parse($sesi->tanggal)->format('l, d F Y') }}</span>
                        </p>
                    </div>
                </div>

                <div class="ins-row-center" style="flex: 1.5;">
                    @if($sesi->materi)
                    <div class="ins-materi-tag">
                        <i class="fas fa-book"></i>
                        <span>{{ $sesi->materi }}</span>
                    </div>
                    @else
                    <div class="ins-materi-tag" style="background: #f1f5f9; color: #94a3b8;">
                        <i class="fas fa-minus-circle"></i>
                        <span>Belum ada materi</span>
                    </div>
                    @endif
                </div>

                <div class="ins-row-right">
                    @if($sesi->absensi_count > 0)
                    <a href="{{ route('instruktur.absensi.absen', $sesi) }}" class="ins-btn-action" style="background: #f1f5f9; color: #10b981; border: 1px solid #10b981; box-shadow: none;">
                        <i class="fas fa-check-circle"></i> Sudah Diisi
                    </a>
                    @else
                    <a href="{{ route('instruktur.absensi.absen', $sesi) }}" class="ins-btn-action">
                        <i class="fas fa-clipboard-check"></i> Input Absensi
                    </a>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="ins-empty-state">
            <div class="ins-empty-icon">
                <i class="fas fa-calendar-plus"></i>
            </div>
            <h4>Belum Ada Sesi</h4>
            <p>Tambahkan sesi pertemuan baru untuk mulai mengisi absensi mahasiswa.</p>
            <div style="margin-top: 1.5rem;">
                <a href="{{ route('instruktur.absensi.create-sesi', $jadwal) }}" class="ins-btn-action">
                    <i class="fas fa-plus"></i> Tambah Sesi Pertama
                </a>
            </div>
        </div>
        @endif
    </div>

    {{-- Tombol Kembali --}}
    <div class="ins-action-bar">
        <a href="{{ route('instruktur.absensi.index') }}" class="ins-btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Daftar Jadwal
        </a>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* ===================================================
       HALAMAN SESI ABSENSI — TEMA HIJAU NAVY-TEAL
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

    /* Pola Titik Geometris (Dot Pattern) */
    .ins-page-header::after {
        content: '';
        position: absolute;
        top: 0; right: 0; bottom: 0; left: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.12) 1.5px, transparent 1.5px);
        background-size: 20px 20px;
        z-index: 1;
        pointer-events: none;
    }

    /* Watermark Icon */
    .ins-header-watermark {
        position: absolute;
        right: 3%;
        bottom: -30%;
        font-size: 12rem;
        color: rgba(255, 255, 255, 0.08);
        transform: rotate(-15deg);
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

    .ins-header-actions {
        display: flex;
        gap: 0.75rem;
        position: relative;
        z-index: 2;
        flex-wrap: wrap;
    }

    /* Tombol-tombol di Header */
    .ins-btn-white {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: #ffffff;
        color: #059669;
        padding: 0.6rem 1.25rem;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .ins-btn-white:hover {
        background: #f8fafc;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
    }

    .ins-btn-outline-white {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255, 255, 255, 0.15);
        color: #ffffff;
        padding: 0.6rem 1.25rem;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s;
        border: 1px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(4px);
    }

    .ins-btn-outline-white:hover {
        background: rgba(255, 255, 255, 0.25);
        transform: translateY(-2px);
    }

    /* -------- DAFTAR SESI -------- */
    .ins-section-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.25rem;
    }

    .ins-section-title h3 {
        font-size: 1.1rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .ins-section-title h3 i {
        color: #10b981;
        font-size: 1rem;
    }

    .ins-class-count {
        font-size: 0.75rem;
        font-weight: 700;
        background: #dcfce7;
        color: #059669;
        padding: 0.3rem 0.8rem;
        border-radius: 8px;
    }

    .ins-classes-list {
        display: flex;
        flex-direction: column;
        gap: 0.85rem;
    }

    .ins-class-row {
        background: white;
        border: 1px solid #f1f5f9;
        border-radius: 16px;
        padding: 1.25rem 1.5rem;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        gap: 1.25rem;
    }

    .ins-class-row:hover {
        box-shadow: 0 8px 30px rgba(15, 23, 42, 0.08);
        border-color: #e2e8f0;
        transform: translateY(-2px);
    }

    .ins-row-left {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        min-width: 0;
    }

    .ins-row-icon {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        font-weight: 800;
        flex-shrink: 0;
    }

    .ins-row-info {
        min-width: 0;
    }

    .ins-row-info h4 {
        font-size: 1.05rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 0.2rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .ins-row-info p {
        font-size: 0.82rem;
        color: #64748b;
        margin: 0;
        font-weight: 500;
    }

    .ins-row-center {
        display: flex;
        align-items: center;
    }

    .ins-materi-tag {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.4rem 0.8rem;
        background: #ecfeff;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #0d9488;
        border: 1px solid #ccfbf1;
    }

    .ins-materi-tag i {
        color: #14b8a6;
    }

    .ins-row-right {
        flex-shrink: 0;
    }

    .ins-btn-action {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 0.7rem 1.25rem;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        border: none;
        cursor: pointer;
    }

    .ins-btn-action:hover {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.3);
        transform: translateY(-2px);
    }

    /* -------- KEADAAN KOSONG -------- */
    .ins-empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 16px;
        border: 2px dashed #e2e8f0;
    }

    .ins-empty-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: linear-gradient(135deg, #dcfce7, #bbf7d0);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2.5rem;
        color: #10b981;
    }

    .ins-empty-state h4 {
        font-size: 1.25rem;
        font-weight: 800;
        color: #1e293b;
        margin: 0 0 0.5rem;
    }

    .ins-empty-state p {
        font-size: 0.9rem;
        color: #64748b;
        margin: 0;
    }

    /* -------- TOMBOL KEMBALI -------- */
    .ins-action-bar {
        margin-top: 1.5rem;
        display: flex;
        justify-content: flex-start;
    }

    .ins-btn-back {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        background: #f1f5f9;
        color: #475569;
        padding: 0.7rem 1.25rem;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s;
    }

    .ins-btn-back:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    /* -------- DESAIN RESPONSIF -------- */
    @media (max-width: 991px) {
        .ins-class-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 1.25rem;
        }

        .ins-row-center {
            width: 100%;
        }

        .ins-row-right {
            width: 100%;
        }

        .ins-btn-action {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 768px) {
        .ins-page-header {
            padding: 1.5rem;
            flex-direction: column;
            align-items: flex-start;
            gap: 1.25rem;
        }

        .ins-header-actions {
            width: 100%;
            flex-direction: column;
        }

        .ins-btn-white, .ins-btn-outline-white {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

