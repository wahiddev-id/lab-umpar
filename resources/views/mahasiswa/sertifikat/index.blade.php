@extends('layouts.mahasiswa')

@section('title', 'Sertifikat Praktikum')

@section('breadcrumb')
    <span>/</span>
    <span>Sertifikat</span>
@endsection

@section('content')
<div class="eduwave-sertifikat">
    
    {{-- ====== HEADER BANNER ====== --}}
    <div class="page-header-banner">
        <div class="banner-content">
            <div class="banner-badge">
                <i class="fas fa-certificate"></i> Sertifikat Saya
            </div>
            <h1>Kumpulan Sertifikat Praktikum</h1>
            <p>Akses dan unduh sertifikat dari seluruh praktikum yang telah berhasil Anda selesaikan.</p>
        </div>
        <div class="banner-action" style="display: flex; gap: 1rem; align-items: center;">
            <div class="stat-badge-light">
                <i class="fas fa-award"></i> {{ $sertifikats->count() }} Terbit
            </div>
        </div>
    </div>

    {{-- ====== DAFTAR SERTIFIKAT ====== --}}
    <div class="section-card">
        <div class="section-header">
            <h3><i class="fas fa-award"></i> Daftar Sertifikat</h3>
        </div>

        @if($sertifikats->count() > 0)
            <div class="sertifikat-list">
                @foreach($sertifikats as $s)
                    @php
                        $iconColors = [
                            0 => ['bg' => '#eff6ff', 'color' => '#2563eb', 'border' => '#bfdbfe'],
                            1 => ['bg' => '#ecfdf5', 'color' => '#059669', 'border' => '#a7f3d0'],
                            2 => ['bg' => '#fef3c7', 'color' => '#d97706', 'border' => '#fde68a'],
                            3 => ['bg' => '#fce7f3', 'color' => '#db2777', 'border' => '#fbcfe8'],
                            4 => ['bg' => '#f3e8ff', 'color' => '#9333ea', 'border' => '#e9d5ff'],
                        ];
                        $ic = $iconColors[$loop->index % 5];
                    @endphp

                    <div class="sertifikat-card-horizontal">
                        {{-- Kiri: Ikon & Judul --}}
                        <div class="card-left">
                            <div class="sertifikat-icon" style="background: {{ $ic['bg'] }}; color: {{ $ic['color'] }}; border: 1px solid {{ $ic['border'] }};">
                                <i class="fas fa-file-certificate"></i>
                            </div>
                            <div class="sertifikat-info-main">
                                <div class="sertifikat-title-row">
                                    <h4 class="sertifikat-title">{{ $s->pendaftaran->praktikum->nama_praktikum ?? '-' }}</h4>
                                    <span class="sertifikat-status">
                                        <i class="fas fa-check-circle"></i> Valid
                                    </span>
                                </div>
                                <div class="sertifikat-subtitle">
                                    <span class="badge-periode">{{ $s->pendaftaran->periode->nama_periode ?? '-' }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Tengah: Info Detail --}}
                        <div class="card-middle">
                            <div class="detail-item">
                                <div class="detail-icon"><i class="fas fa-calendar-check"></i></div>
                                <div class="detail-text">
                                    <strong>Tanggal Terbit</strong>
                                    <span>{{ $s->tanggal_terbit->format('d M Y') }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Kanan: Aksi --}}
                        <div class="card-right">
                            <a href="{{ route('mahasiswa.sertifikat.print', $s->id) }}" target="_blank" class="btn-primary-glow" title="Unduh / Cetak">
                                <i class="fas fa-download"></i> <span class="btn-text">Unduh</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <div class="empty-illustration">
                    <i class="fas fa-award"></i>
                </div>
                <h4>Belum Ada Sertifikat</h4>
                <p>Anda belum memiliki sertifikat yang diterbitkan. Sertifikat akan muncul secara otomatis setelah Anda menyelesaikan praktikum dan dinyatakan lulus.</p>
                <a href="{{ route('mahasiswa.jadwal.index') }}" class="btn-outline-glow" style="display: inline-flex; margin-top: 1rem;">
                    <i class="fas fa-calendar-alt"></i> Lihat Jadwal Praktikum
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
/* ===================================
   EDUWAVE-STYLE SERTIFIKAT
   =================================== */
.eduwave-sertifikat {
    font-family: 'Plus Jakarta Sans', sans-serif;
    color: #1e293b;
    max-width: 1200px;
    margin: 0 auto;
}

/* -------- BANNER HEADER HALAMAN -------- */
.page-header-banner {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    border-radius: 24px;
    padding: 2.5rem 3rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: relative;
    overflow: hidden;
    border: 1px solid #2563eb;
    margin-bottom: 2rem;
    box-shadow: 0 10px 30px rgba(37, 99, 235, 0.15);
}

.page-header-banner::before {
    content: '';
    position: absolute;
    top: -100px;
    right: -50px;
    width: 300px;
    height: 300px;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
    border-radius: 50%;
}

.banner-content {
    position: relative;
    z-index: 2;
    color: white;
    max-width: 65%;
}

.banner-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(255, 255, 255, 0.2);
    color: #ffffff;
    padding: 0.4rem 1.2rem;
    border-radius: 20px;
    font-size: 0.85rem;
    font-weight: 700;
    margin-bottom: 1.25rem;
    backdrop-filter: blur(4px);
}

.banner-content h1 {
    font-size: 2.2rem;
    font-weight: 800;
    margin: 0 0 0.5rem;
    line-height: 1.3;
}

.banner-content p {
    font-size: 1rem;
    opacity: 0.9;
    margin: 0;
    line-height: 1.5;
}

.banner-action {
    position: relative;
    z-index: 2;
}

.stat-badge-light {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: rgba(255, 255, 255, 0.15);
    color: white;
    padding: 0.8rem 1.5rem;
    border-radius: 14px;
    font-size: 1.1rem;
    font-weight: 700;
    border: 1px solid rgba(255, 255, 255, 0.3);
    backdrop-filter: blur(8px);
}

.btn-primary-glow {
    background: white;
    color: #2563eb;
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    font-weight: 700;
    font-size: 0.95rem;
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 15px rgba(37, 99, 235, 0.1);
    border: 1px solid transparent;
}

.btn-primary-glow:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(37, 99, 235, 0.2);
    color: white;
    background: #2563eb;
    border-color: #1d4ed8;
}

.btn-outline-glow {
    background: transparent;
    color: #2563eb;
    padding: 0.75rem 1.5rem;
    border-radius: 12px;
    font-weight: 700;
    font-size: 0.95rem;
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    border: 2px solid #2563eb;
}

.btn-outline-glow:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(37, 99, 235, 0.15);
    color: white;
    background: #2563eb;
}

/* -------- BAGIAN KARTU UTAMA -------- */
.section-card {
    background: white;
    border-radius: 24px;
    padding: 1.75rem 2rem;
    border: 1px solid #f8fafc;
    box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1.25rem;
    border-bottom: 1px solid #f1f5f9;
}

.section-header h3 {
    font-size: 1.3rem;
    font-weight: 800;
    color: #0f172a;
    margin: 0;
    display: flex;
    align-items: center;
    gap: 0.6rem;
}

.section-header h3 i {
    color: #3b82f6;
}

/* -------- SERTIFIKAT LIST & HORIZONTAL CARDS -------- */
.sertifikat-list {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

.sertifikat-card-horizontal {
    background: white;
    border-radius: 20px;
    border: 1px solid #f1f5f9;
    box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    display: flex;
    align-items: center;
    padding: 1.25rem 1.5rem;
    gap: 2rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.sertifikat-card-horizontal:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
    border-color: #e2e8f0;
}

/* Kiri: Ikon & Judul */
.card-left {
    display: flex;
    align-items: center;
    gap: 1.25rem;
    flex: 0 0 45%; 
    min-width: 0;
}

.sertifikat-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.8rem;
    flex-shrink: 0;
}

.sertifikat-info-main {
    display: flex;
    flex-direction: column;
    min-width: 0;
    justify-content: center;
}

.sertifikat-title-row {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 0.35rem;
}

.sertifikat-title {
    font-size: 1.15rem;
    font-weight: 800;
    color: #0f172a;
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.sertifikat-status {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    padding: 0.2rem 0.6rem;
    border-radius: 8px;
    font-size: 0.7rem;
    font-weight: 700;
    color: #059669;
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    flex-shrink: 0;
}

.sertifikat-subtitle {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
}

.badge-periode {
    background: #f8fafc;
    color: #475569;
    border: 1px solid #e2e8f0;
    font-size: 0.75rem;
    font-weight: 600;
    padding: 0.25rem 0.6rem;
    border-radius: 8px;
}

/* Tengah: Detail Info */
.card-middle {
    display: flex;
    align-items: center;
    justify-content: flex-start;
    flex: 1; 
    background: #f8fafc; 
    padding: 0.85rem 1.25rem;
    border-radius: 12px; 
    gap: 1.5rem;
    overflow: hidden;
    min-width: 0;
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 0.85rem;
    min-width: 0;
}

.detail-icon {
    width: 36px; 
    height: 36px;
    background: white;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #3b82f6; 
    font-size: 1rem;
    flex-shrink: 0;
    box-shadow: 0 2px 6px rgba(0,0,0,0.03);
}

.detail-text {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.detail-text strong {
    font-size: 0.65rem;
    text-transform: uppercase;
    color: #64748b;
    letter-spacing: 0.03em;
    margin-bottom: 0.15rem;
}

.detail-text span {
    font-size: 0.9rem;
    font-weight: 700;
    color: #0f172a;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    display: block; 
}

/* Kanan: Aksi */
.card-right {
    flex-shrink: 0;
    display: flex;
    align-items: center;
    justify-content: flex-end;
}

/* -------- KEADAAN KOSONG (EMPTY STATE) -------- */
.empty-state {
    text-align: center;
    padding: 4rem 1rem;
}

.empty-illustration {
    width: 90px;
    height: 90px;
    margin: 0 auto 1.5rem;
    background: #eff6ff;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 2.8rem;
    color: #3b82f6;
}

.empty-state h4 {
    font-size: 1.35rem;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 0.5rem;
}

.empty-state p {
    color: #64748b;
    font-size: 1rem;
    margin-bottom: 0;
    font-weight: 500;
    max-width: 500px;
    margin-left: auto;
    margin-right: auto;
}

/* -------- DESAIN RESPONSIF -------- */
@media (max-width: 992px) {
    .sertifikat-card-horizontal {
        flex-direction: column;
        align-items: stretch;
        gap: 1.5rem;
    }

    .card-left {
        flex: none;
    }

    .card-middle {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }

    .card-right {
        justify-content: flex-start;
    }
    
    .btn-primary-glow {
        width: 100%;
        justify-content: center;
    }
}

@media (max-width: 768px) {
    .page-header-banner {
        flex-direction: column;
        align-items: flex-start;
        gap: 1.75rem;
        padding: 2rem;
    }
    .banner-content { max-width: 100%; }

    .section-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }
}

@media (max-width: 480px) {
    .page-header-banner { padding: 1.5rem; }
    .section-card { padding: 1.25rem; }
    .sertifikat-card-horizontal { padding: 1.25rem; gap: 1.25rem; }
}
</style>
@endpush

