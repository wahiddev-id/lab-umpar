@extends('layouts.admin')

@section('title', 'Pilih Kartu Kontrol')

@section('content')
<div class="main-content-wrapper">
    <!-- Header Banner -->
    <div class="page-banner">
        <div class="banner-bg"></div>
        <div class="banner-content">
            <div class="d-flex justify-content-between align-items-center relative z-10" style="display: flex; justify-content: space-between; align-items: center; position: relative; z-index: 10;">
                <div>
                    <h2 class="banner-title">Cetak Kartu Kontrol</h2>
                    <p class="banner-subtitle">Pilih mata kuliah praktikum untuk dicetak kartu kontrolnya</p>
                </div>
                <div class="banner-action">
                    <a href="{{ route('admin.peserta.index') }}" class="btn-back">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
    </div>

    <div class="content-container">
        <div class="form-layout">
            <!-- Left Column: Student Info -->
            <div class="info-column">
                <div class="info-card user-profile-card">
                    <div class="profile-header">
                        <div class="profile-avatar">
                            @if(isset($user->avatar) && $user->avatar)
                                <img src="{{ asset('storage/' . $user->avatar) }}" alt="{{ $user->nama }}">
                            @else
                                {{ substr($user->nama ?? 'U', 0, 1) }}
                            @endif
                        </div>
                        <h3>{{ $user->nama ?? '-' }}</h3>
                        <span class="badge-nim">{{ $user->nim ?? '-' }}</span>
                    </div>
                    
                    <div class="profile-details mt-4">
                        <div class="detail-item">
                            <div class="detail-icon"><i class="fas fa-layer-group"></i></div>
                            <div class="detail-text">
                                <span class="label">Kelas Terdaftar</span>
                                <span class="value">{{ $pendaftaran->kelas->nama_kelas ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-icon"><i class="fas fa-microscope"></i></div>
                            <div class="detail-text">
                                <span class="label">Periode Praktikum</span>
                                <span class="value">Praktikum {{ $pendaftaran->periode->praktikum_ke_romawi ?? $pendaftaran->periode->praktikum_ke }}</span>
                            </div>
                        </div>
                        <div class="detail-item">
                            <div class="detail-icon"><i class="fas fa-calendar-check"></i></div>
                            <div class="detail-text">
                                <span class="label">Status</span>
                                <span class="value text-success"><i class="fas fa-check-circle"></i> Berhasil Didaftarkan</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: Schedule / Control Cards -->
            <div class="form-column">
                <div class="data-card">
                    <div class="form-section-title">
                        <i class="fas fa-book-open"></i> Daftar Mata Kuliah Praktikum
                    </div>
                    
                    @if($jadwalList->count() > 0)
                        <p class="text-muted mb-4">Terdapat <strong>{{ $jadwalList->count() }} mata kuliah</strong> yang tersedia untuk dicetak kartu kontrolnya pada praktikum ini.</p>
                        
                        <div class="jadwal-list-container">
                            @foreach($jadwalList as $jadwal)
                            <div class="jadwal-modern-card">
                                <div class="j-card-left">
                                    <div class="j-icon">
                                        <i class="fas fa-file-signature"></i>
                                    </div>
                                    <div class="j-details">
                                        <h4>{{ $jadwal->mata_kuliah }}</h4>
                                        <div class="j-meta">
                                            <span class="j-tag"><i class="far fa-clock"></i> {{ $jadwal->hari }}, {{ substr($jadwal->jam_mulai, 0, 5) }}</span>
                                            <span class="j-tag instructor-tag" title="{{ $jadwal->instruktur->nama ?? '-' }}">
                                                <i class="fas fa-chalkboard-teacher"></i> 
                                                <span class="marquee-text-wrapper" style="overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                                    <span class="marquee-text">{{ $jadwal->instruktur->nama ?? '-' }}</span>
                                                </span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <div class="j-card-right">
                                    <a href="{{ route('admin.peserta.kartu-kontrol', [$pendaftaran->id, $jadwal->id]) }}" class="btn-print-action">
                                        <i class="fas fa-print"></i> Cetak Kartu
                                    </a>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state-modern">
                            <div class="empty-icon-wrapper">
                                <i class="fas fa-calendar-times"></i>
                            </div>
                            <h4>Belum Ada Jadwal</h4>
                            <p>Administrator laboratorium belum membuat jadwal mata kuliah untuk periode praktikum ini. Silakan hubungi admin utama.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* ========================================================
       PREMIUM KARTU KONTROL LIST DESIGN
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
        padding: 3rem 2rem 5rem 2rem;
        border-radius: 0 0 2rem 2rem;
        position: relative;
        overflow: hidden;
        margin-bottom: -3rem;
        box-shadow: 0 10px 25px -5px rgba(79, 70, 229, 0.3);
    }

    .banner-bg {
        position: absolute; top: 0; left: 0; right: 0; bottom: 0;
        background-image: url('data:image/svg+xml,%3Csvg width="60" height="60" viewBox="0 0 60 60" xmlns="http://www.w3.org/2000/svg"%3E%3Cg fill="none" fill-rule="evenodd"%3E%3Cg fill="%23ffffff" fill-opacity="0.05"%3E%3Cpath d="M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z"/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');
    }

    .banner-title {
        color: white; font-size: 2rem; font-weight: 800;
        margin: 0 0 0.5rem 0; letter-spacing: -0.025em;
    }

    .banner-subtitle {
        color: var(--primary-light); font-size: 1rem; margin: 0; opacity: 0.9;
    }

    .btn-back {
        background: rgba(255, 255, 255, 0.2); color: white;
        padding: 0.75rem 1.25rem; border-radius: 50px;
        text-decoration: none; font-weight: 600; display: inline-flex;
        align-items: center; gap: 0.5rem; backdrop-filter: blur(4px);
        transition: all 0.3s; border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .btn-back:hover {
        background: white; color: var(--primary-color); transform: translateY(-2px);
    }

    /* Layout */
    .content-container {
        padding: 0 2rem; max-width: 1200px; margin: 0 auto;
        position: relative; z-index: 20;
    }

    .form-layout {
        display: grid; grid-template-columns: 350px 1fr; gap: 2rem; align-items: start;
    }

    @media (max-width: 992px) { .form-layout { grid-template-columns: 1fr; } }

    /* Left Column - Profile Card */
    .info-card {
        background: white; border-radius: var(--radius-xl); padding: 2rem;
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.05);
        animation: slideUp 0.5s ease-out forwards;
    }

    .profile-header {
        text-align: center; padding-bottom: 1.5rem;
        border-bottom: 1px dashed var(--border-color);
    }

    .profile-avatar {
        width: 100px; height: 100px; border-radius: 50%; margin: 0 auto 1.25rem;
        background: linear-gradient(135deg, var(--primary-light) 0%, #c7d2fe 100%);
        color: var(--primary-color); font-size: 2.5rem; font-weight: 800;
        display: flex; align-items: center; justify-content: center;
        box-shadow: 0 8px 16px rgba(79, 70, 229, 0.15);
        border: 4px solid white; overflow: hidden;
    }
    
    .profile-avatar img { width: 100%; height: 100%; object-fit: cover; }

    .profile-header h3 {
        color: var(--text-main); font-weight: 800; font-size: 1.25rem; margin: 0 0 0.5rem 0;
    }

    .badge-nim {
        display: inline-block; background: #f1f5f9; color: #475569;
        padding: 0.25rem 0.75rem; border-radius: 50px; font-size: 0.85rem; font-weight: 600;
        letter-spacing: 1px;
    }

    .profile-details { display: flex; flex-direction: column; gap: 1.25rem; }

    .detail-item { display: flex; gap: 1rem; align-items: center; }

    .detail-icon {
        width: 40px; height: 40px; border-radius: 12px;
        background: var(--primary-light); color: var(--primary-color);
        display: flex; align-items: center; justify-content: center; font-size: 1.1rem;
    }

    .detail-text { display: flex; flex-direction: column; }
    .detail-text .label { color: var(--text-muted); font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.5px; font-weight: 600; margin-bottom: 0.2rem; }
    .detail-text .value { color: var(--text-main); font-weight: 700; font-size: 0.95rem; }
    .text-success { color: #10b981 !important; }

    /* Right Column - Cards */
    .data-card {
        background: white; border-radius: var(--radius-xl); padding: 2.5rem;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
        animation: slideUp 0.6s ease-out forwards; opacity: 0;
    }

    .form-section-title {
        color: var(--text-main); font-weight: 800; font-size: 1.25rem;
        margin-bottom: 0.5rem; display: flex; align-items: center; gap: 0.75rem;
    }
    .form-section-title i { color: var(--primary-color); }

    .jadwal-list-container {
        display: flex; flex-direction: column; gap: 1rem; margin-top: 1.5rem;
    }

    .jadwal-modern-card {
        display: flex; justify-content: space-between; align-items: center; gap: 2rem;
        background: #ffffff; border: 1px solid var(--border-color);
        border-radius: 16px; padding: 1.25rem 1.5rem;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        overflow: hidden;
    }

    .jadwal-modern-card:hover {
        border-color: #c7d2fe; background: #f8fafc;
        transform: translateY(-2px); box-shadow: 0 10px 15px -3px rgba(79, 70, 229, 0.1);
    }

    .j-card-left { display: flex; align-items: center; gap: 1.25rem; min-width: 0; flex: 1; }

    .j-icon {
        width: 48px; height: 48px; border-radius: 14px;
        background: linear-gradient(135deg, var(--primary-color) 0%, #6366f1 100%); color: white;
        display: flex; align-items: center; justify-content: center; font-size: 1.25rem;
        box-shadow: 0 4px 10px rgba(79, 70, 229, 0.2);
        flex-shrink: 0;
    }

    .j-details { min-width: 0; flex: 1; overflow: hidden; }

    .j-details h4 {
        margin: 0 0 0.4rem 0; color: var(--text-main); font-weight: 700; font-size: 1.1rem;
        white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }

    .j-meta { display: flex; gap: 1rem; flex-wrap: wrap; }
    
    .j-tag {
        display: inline-flex; align-items: center; gap: 0.4rem;
        font-size: 0.85rem; color: var(--text-muted); background: #f1f5f9;
        padding: 0.25rem 0.75rem; border-radius: 6px; font-weight: 500;
        max-width: 100%; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    
    .j-tag i { color: var(--primary-color); flex-shrink: 0; }
    
    .j-tag.instructor-tag {
        max-width: 250px;
        position: relative;
    }

    /* Marquee effect for long names on hover */
    .j-tag.instructor-tag:hover .marquee-text {
        display: inline-block;
        animation: marquee 5s linear infinite;
        padding-right: 30px; /* Space before it repeats */
    }

    @keyframes marquee {
        0%   { transform: translateX(0); }
        100% { transform: translateX(-100%); }
    }

    .j-card-right { flex-shrink: 0; }

    .btn-print-action {
        background: #e0e7ff; color: var(--primary-dark);
        padding: 0.75rem 1.25rem; border-radius: 10px; font-weight: 700; font-size: 0.9rem;
        text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;
        transition: all 0.2s; white-space: nowrap; border: 1px solid transparent;
    }

    .btn-print-action:hover {
        background: var(--primary-color); color: white; transform: scale(1.05);
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
    }

    @media (max-width: 768px) {
        .jadwal-modern-card { flex-direction: column; align-items: flex-start; gap: 1.5rem; padding: 1.25rem; }
        .j-card-right { width: 100%; }
        .btn-print-action { width: 100%; justify-content: center; }
    }

    /* Empty State */
    .empty-state-modern { text-align: center; padding: 4rem 2rem; background: #f8fafc; border-radius: 16px; border: 2px dashed #cbd5e1; }
    .empty-icon-wrapper {
        width: 80px; height: 80px; background: white; border-radius: 50%;
        display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;
        box-shadow: 0 4px 6px rgba(0,0,0,0.05); color: #94a3b8; font-size: 2.5rem;
    }
    .empty-state-modern h4 { color: var(--text-main); font-weight: 700; font-size: 1.25rem; margin-bottom: 0.5rem; }
    .empty-state-modern p { color: var(--text-muted); max-width: 400px; margin: 0 auto; line-height: 1.6; }

    @keyframes slideUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>
@endpush
