@extends('layouts.mahasiswa')

@section('title', 'Jadwal Praktikum')

@section('breadcrumb')
    <span>/</span>
    <span>Jadwal</span>
@endsection

@section('content')
<div class="eduwave-jadwal">
    
    {{-- ====== HEADER BANNER ====== --}}
    <div class="page-header-banner">
        <div class="banner-content">
            <div class="banner-badge">
                <i class="fas fa-calendar-alt"></i> Jadwal Praktikum
            </div>
            <h1>Jadwal Praktikum Anda</h1>
            <p>Lihat detail waktu, ruang, dan instruktur untuk praktikum yang sedang Anda ikuti di semester ini.</p>
        </div>
        <div class="banner-action">
            <a href="{{ route('mahasiswa.jadwal.export-pdf') }}" class="btn-primary-glow" target="_blank">
                <i class="fas fa-file-pdf"></i> Cetak PDF
            </a>
        </div>
    </div>

    {{-- ====== DAFTAR JADWAL ====== --}}
    <div class="section-card">
        <div class="section-header">
            <h3><i class="fas fa-th-large"></i> Daftar Jadwal Praktikum</h3>
            <div class="stat-badge">
                <i class="fas fa-flask"></i> {{ $jadwal->count() }} Praktikum Aktif
            </div>
        </div>

        @if($jadwal->count() > 0)
            <div class="jadwal-list">
                @foreach($jadwal as $j)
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

                    <div class="jadwal-card-horizontal">
                        {{-- Kiri: Ikon & Judul --}}
                        <div class="card-left">
                            <div class="jadwal-icon" style="background: {{ $ic['bg'] }}; color: {{ $ic['color'] }}; border: 1px solid {{ $ic['border'] }};">
                                <i class="fas fa-microscope"></i>
                            </div>
                            <div class="jadwal-info-main">
                                <div class="jadwal-title-row">
                                    <h4 class="jadwal-title">{{ $j->mata_kuliah ?? '-' }}</h4>
                                    <span class="jadwal-status">
                                        <i class="fas fa-circle" style="color: #10b981;"></i> Aktif
                                    </span>
                                </div>
                                <div class="jadwal-subtitle">
                                    <span class="badge-mk">{{ $j->praktikum->nama_praktikum ?? '-' }}</span>
                                    <span class="badge-kelas">Kelas {{ $j->kelas->nama_kelas ?? '-' }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Tengah: Detail Info --}}
                        <div class="card-middle">
                            <div class="detail-item">
                                <div class="detail-icon"><i class="fas fa-clock"></i></div>
                                <div class="detail-text">
                                    <strong>Waktu</strong>
                                    <span>{{ $j->hari }}, {{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') }}</span>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-icon"><i class="fas fa-map-marker-alt"></i></div>
                                <div class="detail-text">
                                    <strong>Ruang</strong>
                                    <span>{{ $j->ruangan->nama_ruangan ?? '-' }}</span>
                                </div>
                            </div>
                            <div class="detail-item">
                                <div class="detail-icon"><i class="fas fa-user-tie"></i></div>
                                <div class="detail-text">
                                    <strong>Instruktur</strong>
                                    <span>{{ $j->instruktur->nama ?? '-' }}</span>
                                </div>
                            </div>
                        </div>

                        {{-- Kanan: Aksi --}}
                        <div class="card-right">
                            <a href="{{ route('mahasiswa.jadwal.show', $j) }}" class="btn-icon-detail" title="Lihat Detail">
                                <span class="btn-text">Lihat Detail</span>
                                <i class="fas fa-chevron-right"></i>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <div class="empty-illustration">
                    <i class="fas fa-calendar-times"></i>
                </div>
                <h4>Belum Ada Jadwal</h4>
                <p>Anda belum memiliki jadwal praktikum. Jadwal akan muncul setelah pendaftaran Anda disetujui.</p>
                <a href="{{ route('mahasiswa.pendaftaran.index') }}" class="btn-primary-glow" style="display: inline-flex; margin-top: 1rem;">
                    <i class="fas fa-external-link-alt"></i> Cek Status Pendaftaran
                </a>
            </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
/* ===================================
   EDUWAVE-STYLE JADWAL
   =================================== */
.eduwave-jadwal {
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

.btn-primary-glow {
    background: white;
    color: #2563eb;
    padding: 0.8rem 1.75rem;
    border-radius: 14px;
    font-weight: 700;
    font-size: 1rem;
    display: inline-flex;
    align-items: center;
    gap: 0.6rem;
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    box-shadow: 0 4px 15px rgba(255, 255, 255, 0.2);
    border: 1px solid transparent;
}

.btn-primary-glow:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 25px rgba(255, 255, 255, 0.3);
    color: #1e3a8a; /* Biru lebih gelap */
    background: #f8fafc; /* Abu-abu sangat terang */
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

.stat-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    background: #eff6ff;
    color: #2563eb;
    padding: 0.5rem 1rem;
    border-radius: 12px;
    font-size: 0.85rem;
    font-weight: 700;
    border: 1px solid #dbeafe;
}

/* -------- JADWAL LIST & HORIZONTAL CARDS -------- */
.jadwal-list {
    display: flex;
    flex-direction: column;
    gap: 1.25rem;
}

.jadwal-card-horizontal {
    background: white;
    border-radius: 20px;
    border: 1px solid #f1f5f9;
    box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    display: flex;
    align-items: center;
    padding: 1.25rem 1.5rem; /* slightly less vertical padding */
    gap: 2rem;
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
}

.jadwal-card-horizontal:hover {
    transform: translateY(-3px);
    box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
    border-color: #e2e8f0;
}

/* Kiri: Ikon & Judul */
.card-left {
    display: flex;
    align-items: center; /* Tetap di tengah agar selaras dengan sisa baris */
    gap: 1.25rem;
    flex: 0 0 30%; /* Alokasi lebar untuk judul */
    min-width: 0;
}

.jadwal-icon {
    width: 60px;
    height: 60px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    flex-shrink: 0;
}

.jadwal-info-main {
    display: flex;
    flex-direction: column;
    min-width: 0;
    justify-content: center;
}

.jadwal-title-row {
    display: flex;
    align-items: center; /* Sejajar kiri-kanan */
    gap: 0.5rem;
    margin-bottom: 0.25rem;
}

.jadwal-title {
    font-size: 1.1rem; /* Sedikit dikecilkan agar proporsional */
    font-weight: 800;
    color: #0f172a;
    margin: 0;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.jadwal-status {
    background: #ecfdf5;
    border: 1px solid #a7f3d0;
    padding: 0.15rem 0.4rem; /* Lebih tipis */
    border-radius: 6px;
    font-size: 0.6rem;
    font-weight: 700;
    color: #059669;
    display: inline-flex;
    align-items: center;
    gap: 0.25rem;
    flex-shrink: 0;
}

.jadwal-subtitle {
    display: flex;
    flex-wrap: wrap;
    gap: 0.4rem; /* Lebih rapat ke judul utama */
}

.badge-mk {
    background: #e0f2fe; /* Biru sangat muda (sky-100) */
    color: #0369a1; /* Teks biru gelap (sky-700) */
    font-size: 0.7rem;
    font-weight: 700;
    padding: 0.2rem 0.5rem;
    border-radius: 6px;
    border: 1px solid #bae6fd;
}

.badge-kelas {
    background: #f8fafc; /* Abu-abu sangat muda (slate-50) */
    color: #475569; /* Teks abu-abu gelap (slate-600) */
    border: 1px solid #e2e8f0;
    font-size: 0.7rem;
    font-weight: 600;
    padding: 0.2rem 0.5rem;
    border-radius: 6px;
}

/* Tengah: Detail Info */
.card-middle {
    display: flex;
    align-items: center;
    justify-content: space-between; /* Distribusi rata kiri-kanan */
    flex: 1; 
    background: #f1f5f9; /* diubah menjadi abu-abu yang sedikit lebih gelap */
    padding: 0.85rem 1.25rem;
    border-radius: 12px; 
    gap: 1rem;
    flex-wrap: nowrap; /* Jangan perbolehkan turun baris */
    overflow: hidden; /* Pastikan isi tidak keluar dari kotak */
    min-width: 0; /* Izinkan menyusut */
}

.detail-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    flex: 1 1 0; /* Bagi rata lebar masing-masing item */
    min-width: 0; /* Wajib agar teks bisa terpotong */
    overflow: hidden; /* Batasi isi item */
}

.detail-icon {
    width: 32px; 
    height: 32px;
    background: white;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #475569; /* warna ikon lebih gelap */
    font-size: 0.85rem;
    flex-shrink: 0;
    box-shadow: 0 2px 4px rgba(0,0,0,0.04);
}

.detail-text {
    display: flex;
    flex-direction: column;
    min-width: 0;
    max-width: 100%;
}

.detail-text strong {
    font-size: 0.6rem;
    text-transform: uppercase;
    color: #475569; /* warna label lebih gelap agar kontrasnya lebih baik */
    letter-spacing: 0.03em;
    margin-bottom: 0.15rem;
}

.detail-text span {
    font-size: 0.85rem;
    font-weight: 700;
    color: #0f172a; /* warna abu-abu kebiruan pekat agar menonjol di atas latar belakang */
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

.btn-icon-detail {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 40px;
    height: 40px;
    background: #dbeafe; /* warna biru pekat untuk latar belakang */
    color: #1d4ed8;      /* warna biru pekat untuk teks */
    border-radius: 50%; 
    font-size: 1.1rem;
    text-decoration: none;
    transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    gap: 0.5rem; /* berlaku saat teks dimunculkan */
}

.btn-icon-detail .btn-text {
    display: none; /* disembunyikan pada tampilan desktop */
    font-size: 0.9rem;
    font-weight: 700;
}

.btn-icon-detail:hover {
    background: #1d4ed8;
    color: white;
    transform: translateX(3px); 
    box-shadow: 0 4px 12px rgba(37, 99, 235, 0.2);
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
}

.empty-state .btn-primary-glow {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
}

.empty-state .btn-primary-glow:hover {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    box-shadow: 0 8px 25px rgba(37, 99, 235, 0.25);
    color: white;
}

/* -------- DESAIN RESPONSIF -------- */
@media (max-width: 992px) {
    .jadwal-card-horizontal {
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
        gap: 1.25rem;
    }

    .card-right {
        justify-content: flex-start;
    }
    
    .btn-icon-detail {
        width: 100%;
        height: auto;
        padding: 0.85rem 1.5rem;
        border-radius: 12px;
        justify-content: center;
        background: #2563eb; /* Biru solid di mobile */
        color: white; /* Teks putih */
    }

    .btn-icon-detail .btn-text {
        display: block; /* Munculkan teks di mobile */
    }

    .btn-icon-detail:hover {
        background: #1d4ed8; /* Biru lebih gelap saat hover */
        transform: translateY(-2px); /* ubah animasi hover jadi ke atas pada mobile, bukan ke kanan */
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
    .jadwal-card-horizontal { padding: 1.25rem; gap: 1.25rem; }
}
</style>
@endpush

