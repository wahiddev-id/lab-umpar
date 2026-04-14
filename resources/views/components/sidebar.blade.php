@props(['role' => 'admin'])

<aside id="sidebar" class="sidebar">
    <!-- Logo Header -->
    <div class="sidebar-header">
        <a href="{{ route($role . '.dashboard') }}" class="sidebar-logo">
            <img src="{{ asset('images/logo-lab.png') }}" alt="Logo" class="logo-img">
            <div class="logo-text-wrapper">
                <span class="logo-title">Lab<span class="logo-subtitle">Informatika</span></span>
                <span class="logo-umpar">UMPAR</span>
            </div>
        </a>
    </div>
    
    <!-- Navigation Menu -->
    <nav class="sidebar-nav">
        @if($role === 'admin')
            <div class="nav-section">
                <span class="nav-section-title">Menu Utama</span>
            </div>
            <a href="{{ route('admin.dashboard') }}" 
               class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-home"></i></span>
                <span class="nav-text">Dashboard</span>
            </a>
            
            {{-- Master Data --}}
            <div class="nav-section">
                <span class="nav-section-title">Master Data</span>
            </div>
                <a href="{{ route('admin.peserta.index') }}" 
                   class="nav-item {{ request()->routeIs('admin.peserta.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="fas fa-users"></i></span>
                    <span class="nav-text">Peserta</span>
                </a>
                <a href="{{ route('admin.instruktur.index') }}" 
                   class="nav-item {{ request()->routeIs('admin.instruktur.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="fas fa-chalkboard-teacher"></i></span>
                    <span class="nav-text">Instruktur</span>
                </a>
                <a href="{{ route('admin.praktikum.index') }}" 
                   class="nav-item {{ request()->routeIs('admin.praktikum.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="fas fa-book"></i></span>
                    <span class="nav-text">Praktikum</span>
                </a>
                <a href="{{ route('admin.kelas.index') }}" 
                   class="nav-item {{ request()->routeIs('admin.kelas.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="fas fa-layer-group"></i></span>
                    <span class="nav-text">Kelas</span>
                </a>
                <a href="{{ route('admin.ruangan.index') }}" 
                   class="nav-item {{ request()->routeIs('admin.ruangan.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="fas fa-door-open"></i></span>
                    <span class="nav-text">Ruangan</span>
                </a>
                <a href="{{ route('admin.laboratories.index') }}" 
                   class="nav-item {{ request()->routeIs('admin.laboratories.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="fas fa-flask"></i></span>
                    <span class="nav-text">Laboratorium</span>
                </a>
                <a href="{{ route('admin.facilities.index') }}" 
                   class="nav-item {{ request()->routeIs('admin.facilities.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="fas fa-list-ul"></i></span>
                    <span class="nav-text">Fasilitas</span>
                </a>
            {{-- Konten Publik --}}
            <div class="nav-section">
                <span class="nav-section-title">Konten Publik</span>
            </div>
                <a href="{{ route('admin.video-profiles.index') }}" 
                   class="nav-item {{ request()->routeIs('admin.video-profiles.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="fab fa-youtube"></i></span>
                    <span class="nav-text">Profil Video</span>
                </a>
                <a href="{{ route('admin.student-works.index') }}" 
                   class="nav-item {{ request()->routeIs('admin.student-works.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="fas fa-trophy"></i></span>
                    <span class="nav-text">Karya Mahasiswa</span>
                </a>
                <a href="{{ route('admin.news.index') }}" 
                   class="nav-item {{ request()->routeIs('admin.news.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="far fa-newspaper"></i></span>
                    <span class="nav-text">Berita</span>
                </a>
                <a href="{{ route('admin.announcements.index') }}" 
                   class="nav-item {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="fas fa-bullhorn"></i></span>
                    <span class="nav-text">Pengumuman</span>
                </a>
                <a href="{{ route('admin.hero-images.index') }}" 
                   class="nav-item {{ request()->routeIs('admin.hero-images.*') ? 'active' : '' }}">
                    <span class="nav-icon"><i class="fas fa-images"></i></span>
                    <span class="nav-text">Gambar Hero</span>
                </a>
            <div class="nav-section">
                <span class="nav-section-title">Akademik</span>
            </div>
            <a href="{{ route('admin.periode.index') }}" 
               class="nav-item {{ request()->routeIs('admin.periode.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-calendar-alt"></i></span>
                <span class="nav-text">Periode</span>
            </a>
            <a href="{{ route('admin.jadwal.index') }}" 
               class="nav-item {{ request()->routeIs('admin.jadwal.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-clock"></i></span>
                <span class="nav-text">Jadwal</span>
            </a>
            <a href="{{ route('admin.pendaftaran.index') }}" 
               class="nav-item {{ request()->routeIs('admin.pendaftaran.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-file-alt"></i></span>
                <span class="nav-text" style="flex: 1;">Pendaftaran</span>
                @if(isset($pendingCount) && $pendingCount > 0)
                    <span class="nav-badge">{{ $pendingCount }}</span>
                @endif
            </a>
            <a href="{{ route('admin.absensi.index') }}" 
               class="nav-item {{ request()->routeIs('admin.absensi.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-clipboard-check"></i></span>
                <span class="nav-text">Absensi</span>
            </a>
            
        @elseif($role === 'instruktur')
            <div class="nav-section">
                <span class="nav-section-title">Menu Utama</span>
            </div>
            <a href="{{ route('instruktur.dashboard') }}" 
               class="nav-item {{ request()->routeIs('instruktur.dashboard') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-home"></i></span>
                <span class="nav-text">Dashboard</span>
            </a>
            
            <div class="nav-section">
                <span class="nav-section-title">Praktikum</span>
            </div>
            <a href="{{ route('instruktur.absensi.index') }}" 
               class="nav-item {{ request()->routeIs('instruktur.absensi.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-clipboard-check"></i></span>
                <span class="nav-text">Absensi</span>
            </a>
            <a href="{{ route('instruktur.nilai.index') }}" 
               class="nav-item {{ request()->routeIs('instruktur.nilai.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-star"></i></span>
                <span class="nav-text">Nilai</span>
            </a>
            <a href="{{ route('instruktur.modul.index') }}" 
               class="nav-item {{ request()->routeIs('instruktur.modul.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-book-open"></i></span>
                <span class="nav-text">Tambah Modul</span>
            </a>
            
        @elseif($role === 'peserta')
            <div class="nav-section">
                <span class="nav-section-title">Menu Utama</span>
            </div>
            <a href="{{ route('peserta.dashboard') }}" 
               class="nav-item {{ request()->routeIs('peserta.dashboard') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-home"></i></span>
                <span class="nav-text">Dashboard</span>
            </a>
            
            <div class="nav-section">
                <span class="nav-section-title">Praktikum</span>
            </div>
            <a href="{{ route('peserta.pendaftaran.index') }}" 
               class="nav-item {{ request()->routeIs('peserta.pendaftaran.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-file-alt"></i></span>
                <span class="nav-text">Pendaftaran</span>
            </a>
            <a href="{{ route('peserta.jadwal.index') }}" 
               class="nav-item {{ request()->routeIs('peserta.jadwal.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-calendar-alt"></i></span>
                <span class="nav-text">Jadwal</span>
            </a>
            
        @elseif($role === 'mahasiswa')
            <div class="nav-section">
                <span class="nav-section-title">Menu Utama</span>
            </div>
            <a href="{{ route('mahasiswa.dashboard') }}" 
               class="nav-item {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-home"></i></span>
                <span class="nav-text">Dashboard</span>
            </a>
            
            <div class="nav-section">
                <span class="nav-section-title">Praktikum</span>
            </div>
            <a href="{{ route('mahasiswa.pendaftaran.index') }}" 
               class="nav-item {{ request()->routeIs('mahasiswa.pendaftaran.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-file-alt"></i></span>
                <span class="nav-text">Pendaftaran</span>
            </a>
            <a href="{{ route('mahasiswa.jadwal.index') }}" 
               class="nav-item {{ request()->routeIs('mahasiswa.jadwal.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-calendar-alt"></i></span>
                <span class="nav-text">Jadwal Saya</span>
            </a>
            <a href="{{ route('mahasiswa.sertifikat.index') }}" 
               class="nav-item {{ request()->routeIs('mahasiswa.sertifikat.*') ? 'active' : '' }}">
                <span class="nav-icon"><i class="fas fa-certificate"></i></span>
                <span class="nav-text">Sertifikat</span>
            </a>
        @endif
    </nav>
    
    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        {{-- Logout Button --}}
        <form action="{{ route('logout') }}" method="POST" class="sidebar-logout-form">
            @csrf
            <button type="submit" class="sidebar-logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </form>

    </div>
</aside>

@php
    $theme = [
        'bg' => '#1e1b4b', // Default Indigo 950 (Admin)
        'active' => '#4f46e5', // Default Indigo 600
        'hover' => 'rgba(255, 255, 255, 0.08)',
        'text_inactive' => '#c7d2fe', // Indigo 200
        'logo_subtitle' => '#a5b4fc', // Indigo 300
        'glow_color' => 'rgba(79, 70, 229, 0.4)', // Indigo 600 glow
        'neon_border' => 'linear-gradient(180deg, #818cf8 0%, #6366f1 100%)', // Indigo 400 to 500
        'neon_shadow' => 'rgba(129, 140, 248, 0.8)', // Indigo 400 shadow
        'icon_hover' => '#c7d2fe', // Indigo 200
        'icon_hover_glow' => 'rgba(99, 102, 241, 0.6)', // Indigo 500 glow
        'icon_active' => '#818cf8', // Indigo 400
    ];

    if ($role === 'instruktur') {
        $theme = [
            'bg' => '#064e3b', // Deep Emerald / Green
            'active' => '#16a34a', // Green 600
            'hover' => 'rgba(255, 255, 255, 0.08)',
            'text_inactive' => '#a7f3d0', // Light emerald text
            'logo_subtitle' => '#6ee7b7', // Emerald accent
            'glow_color' => 'rgba(22, 163, 74, 0.4)',
            'neon_border' => 'linear-gradient(180deg, #34d399 0%, #10b981 100%)',
            'neon_shadow' => 'rgba(52, 211, 153, 0.8)',
            'icon_hover' => '#6ee7b7',
            'icon_hover_glow' => 'rgba(16, 185, 129, 0.6)',
            'icon_active' => '#ffffff',
        ];
    }
@endphp

<style>
/* =====================================================
   DYNAMIC SIDEBAR (BRAND MATCHING)
   ===================================================== */
:root {
    --sidebar-width: 220px;
    --sidebar-bg: {{ $theme['bg'] }};
    --sidebar-nav-hover: {{ $theme['hover'] }};
    --sidebar-nav-active: {{ $theme['active'] }};
    --text-inactive: {{ $theme['text_inactive'] }};
    --text-active: #ffffff;
    
    --theme-logo-subtitle: {{ $theme['logo_subtitle'] }};
    --theme-glow: {{ $theme['glow_color'] }};
    --theme-neon-border: {{ $theme['neon_border'] }};
    --theme-neon-shadow: {{ $theme['neon_shadow'] }};
    --theme-icon-hover: {{ $theme['icon_hover'] }};
    --theme-icon-hover-glow: {{ $theme['icon_hover_glow'] }};
    --theme-icon-active: {{ $theme['icon_active'] }};
}

.sidebar {
    position: fixed;
    left: 0;
    top: 0;
    width: var(--sidebar-width);
    height: 100vh;
    background: var(--sidebar-bg);
    z-index: 1000;
    display: flex;
    flex-direction: column;
    transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    color: white;
    box-shadow: 4px 0 20px rgba(0,0,0,0.05);
}

/* Sidebar Header */
.sidebar-header {
    padding: 2rem 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.sidebar-logo {
    display: flex;
    align-items: center;
    gap: 0.6rem; /* Slightly reduced gap */
    text-decoration: none;
    color: white;
}

.logo-img {
    height: 38px;
    width: auto;
    object-fit: contain;
}

.logo-text-wrapper {
    display: flex;
    flex-direction: column;
}

.logo-title {
    font-size: 1.1rem; /* Reduced from 1.25rem to prevent edge touching */
    font-weight: 800;
    line-height: 1;
    color: #ffffff;
    letter-spacing: 0;
}

.logo-subtitle {
    color: var(--theme-logo-subtitle); /* Dynamic accent */
    font-weight: 800;
}

.logo-umpar {
    font-size: 0.6rem;
    color: #94a3b8; /* Slate light gray */
    font-weight: 700;
    letter-spacing: 0.08em;
    margin-top: 2px;
}

/* Navigation */
.sidebar-nav {
    flex: 1;
    padding: 1rem 1rem;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 0.25rem;
}

.sidebar-nav::-webkit-scrollbar { width: 4px; }
.sidebar-nav::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }
.sidebar-nav::-webkit-scrollbar-track { background: transparent; }

.nav-section {
    padding: 1.5rem 1rem 0.5rem;
}

.nav-section-title {
    font-size: 0.7rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: var(--theme-logo-subtitle); /* Match accent color */
    opacity: 0.8;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 0.85rem 1.25rem;
    color: var(--text-inactive);
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.25, 1, 0.5, 1);
    border-radius: 8px; /* Slightly sharper for tech feel */
    position: relative;
    font-weight: 500;
    overflow: hidden; /* For gradient background effects */
}

/* Hover: Subtle tech gradient glow */
.nav-item:hover {
    color: white;
    background: linear-gradient(90deg, rgba(37, 99, 235, 0.15) 0%, rgba(139, 92, 246, 0.05) 100%);
    transform: translateX(4px);
}

/* Active: Thick Left Border Accent + 10% Background + Neon Glow */
.nav-item.active {
    background: rgba(255, 255, 255, 0.05); /* slightly lighter bg */
    color: white;
    /* Soft glowing shadow from the left */
    box-shadow: inset 4px 0 20px -5px var(--theme-glow);
}

.nav-item.active::before {
    content: '';
    position: absolute;
    left: 0;
    top: 0;
    bottom: 0;
    width: 4px;
    /* Neon gradient border */
    background: var(--theme-neon-border);
    border-radius: 4px;
    box-shadow: 0 0 12px var(--theme-neon-shadow); /* Strong Pendar / Glow */
    display: block; 
}

.nav-icon {
    width: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.1rem;
    position: relative;
    z-index: 2;
    transition: all 0.3s ease;
}

.nav-item:hover .nav-icon {
    /* Glowing icon on hover */
    filter: drop-shadow(0 0 8px var(--theme-icon-hover-glow));
    color: var(--theme-icon-hover);
    transform: scale(1.1);
}

.nav-item.active .nav-icon {
    color: var(--theme-icon-active);
    filter: drop-shadow(0 0 10px var(--theme-neon-shadow));
}

.nav-text {
    font-size: 0.95rem;
    position: relative;
    z-index: 2;
}

/* Sidebar Footer */
.sidebar-footer {
    padding: 1.5rem;
    border-top: 1px solid rgba(255, 255, 255, 0.05);
    background: rgba(0, 0, 0, 0.15); /* Slightly darker footer */
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.sidebar-logout-btn {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.5rem;
    padding: 0.85rem 1rem;
    background: rgba(239, 68, 68, 0.1); /* Soft red tint */
    border: 1px solid rgba(239, 68, 68, 0.2);
    border-radius: 10px;
    color: #fca5a5;
    font-size: 0.9rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
}

.sidebar-logout-btn:hover {
    background: rgba(239, 68, 68, 0.25);
    color: #fecaca;
    transform: translateY(-1px);
}

/* Mobile Responsive */
@media (max-width: 1024px) {
    .sidebar {
        transform: translateX(-100%);
        box-shadow: 4px 0 24px rgba(0,0,0,0.3);
    }
    
    .sidebar.active {
        transform: translateX(0);
    }
}
</style>
