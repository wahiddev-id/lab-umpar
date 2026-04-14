@extends('layouts.app')

@section('body')
    <!-- Overlay for mobile -->
    <div class="overlay" id="overlay"></div>

    <!-- Sidebar Component -->
    <x-sidebar role="mahasiswa" />

    <!-- Main Content -->
    <main class="main-content">
        <!-- Premium Header/Navbar -->
        @php
            $user = Auth::user();
            $peserta = $user->peserta ?? null;
        @endphp
        <header class="header">
            {{-- Mobile: Title left --}}
            <div class="header-mobile-left">
                <button class="menu-toggle" id="menuToggleMobile">
                   <i class="fas fa-bars"></i>
                </button>
                <h1 class="mobile-title">@yield('title', 'Dashboard')</h1>
            </div>

            {{-- Desktop: Search & Info --}}
            <div class="header-left">
                <button class="menu-toggle desktop-toggle" id="menuToggleDesktop">
                    <i class="fas fa-bars"></i>
                </button>
                <div class="search-container">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="search-input" placeholder="Cari course, jadwal, atau instruktur...">
                </div>
            </div>

            {{-- Desktop: Right side --}}
            <div class="header-right">
                <div class="time-remaining">
                    <i class="fas fa-clock"></i>
                    <span>{{ now()->format('H:i') }} WIB</span>
                </div>

                @if(!$peserta && !request()->routeIs('mahasiswa.pendaftaran.create') && !request()->routeIs('mahasiswa.pendaftaran.show'))
                     <a href="{{ route('mahasiswa.pendaftaran.create') }}" class="btn-new-course">
                        Praktikum Baru
                    </a>
                @endif
                
                {{-- User Menu --}}
                <div class="user-menu">
                    <div class="user-info">
                        <div class="user-name">{{ $user->nama ?? 'Mahasiswa' }}</div>
                        <div class="user-role">{{ $user->nim ?? '-' }}</div>
                    </div>
                    <div class="user-avatar" id="userDropdownToggle" style="cursor: pointer; position: relative;">
                        @if($user->avatar && Storage::disk('public')->exists($user->avatar))
                            <img src="{{ Storage::url($user->avatar) }}" alt="Avatar {{ $user->nama }}">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->nama) }}&background=0D8ABC&color=fff" alt="User">
                        @endif
                    </div>

                    {{-- Dropdown Menu --}}
                    <div class="dropdown-menu" id="userDropdownMenu">
                        <div class="dropdown-header">
                            <strong>{{ $user->nama }}</strong>
                            <span>{{ $user->nim }}</span>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('mahasiswa.dashboard') }}" class="dropdown-item">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                        <a href="{{ route('mahasiswa.profile.edit') }}" class="dropdown-item">
                            <i class="fas fa-cog"></i> Pengaturan
                        </a>
                        <div class="dropdown-divider"></div>
                        <form method="POST" action="{{ route('logout') }}" id="logout-form" style="margin: 0;">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger" style="width: 100%; text-align: left; background: none; border: none;">
                                <i class="fas fa-sign-out-alt"></i> Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        <!-- Content -->
        <div class="content">
            @if(session('success'))
                <x-alert type="success">{{ session('success') }}</x-alert>
            @endif

            @if(session('error'))
                <x-alert type="error">{{ session('error') }}</x-alert>
            @endif

            @if($errors->any())
                <x-alert type="error">
                    <ul style="margin: 0; padding-left: 1rem;">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </x-alert>
            @endif

            @yield('content')
        </div>

    </main>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: "{{ session('success') }}",
                    confirmButtonColor: '#0f766e',
                    timer: 3000,
                    timerProgressBar: true
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: "{{ session('error') }}",
                    confirmButtonColor: '#ef4444'
                });
            @endif
        });

        // Menu Toggle for Mobile
        const menuToggle = document.getElementById('menuToggle');
        const menuToggleDesktop = document.getElementById('menuToggleDesktop');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        // Mobile toggle
        if (menuToggle) {
            menuToggle.addEventListener('click', () => {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
            });
        }

        // Desktop/Tablet toggle
        if (menuToggleDesktop) {
            menuToggleDesktop.addEventListener('click', () => {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
            });
        }

        if (overlay) {
            overlay.addEventListener('click', () => {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
            });
        }

        // User Dropdown
        const dropdownToggle = document.getElementById('userDropdownToggle');
        const dropdownMenu = document.getElementById('userDropdownMenu');

        if (dropdownToggle) {
            dropdownToggle.addEventListener('click', (e) => {
                e.stopPropagation();
                dropdownMenu.classList.toggle('show');
            });

            document.addEventListener('click', () => {
                dropdownMenu.classList.remove('show');
            });
        }
    </script>
@endsection

@push('styles')
<style>
    :root {
        --sidebar-width: 220px;
        --header-height: 80px;
        --primary-color: #2563eb; /* Blue 600 */
        --sidebar-bg: #1e293b; /* Slate 800 */
        --bg-main: #e8edf2; /* Distinct Off-White */
    }

    .main-content {
        margin-left: var(--sidebar-width);
        min-height: 100vh;
        display: flex;
        flex-direction: column;
        background: var(--bg-main);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .content {
        padding: 2rem;
        flex: 1;
        max-width: 1600px;
        width: 100%;
        margin: 0 auto;
    }

    /* Premium Header */
    .header {
        height: var(--header-height);
        background: white;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 2rem;
        position: sticky;
        top: 0;
        z-index: 100;
        /* No shadow for cleaner look, maybe subtle border */
        /* border-bottom: 1px solid #e5e7eb; */
    }

    .header-left {
        display: flex;
        align-items: center;
        gap: 2rem;
        flex: 1;
    }

    /* Search Bar */
    .search-container {
        position: relative;
        width: 100%;
        max-width: 400px;
    }

    .search-input {
        width: 100%;
        padding: 0.75rem 1rem 0.75rem 2.5rem;
        border: none;
        background: #f1f5f9;
        border-radius: 12px;
        font-size: 0.9rem;
        color: #334155;
        transition: all 0.2s;
    }

    .search-input:focus {
        background: white;
        box-shadow: 0 0 0 2px #e2e8f0;
        outline: none;
    }

    .search-icon {
        position: absolute;
        left: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
    }

    .page-info { display: none; } /* Hide old breadcrumb for cleaner look */

    .header-right {
        display: flex;
        align-items: center;
        gap: 1.5rem;
    }

    .time-remaining {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #64748b;
        font-size: 0.875rem;
        font-weight: 500;
        background: #f8fafc;
        padding: 0.5rem 1rem;
        border-radius: 50px;
    }

    .btn-new-course {
        background: #1e40af;
        color: white;
        padding: 0.6rem 1.25rem;
        border-radius: 10px;
        font-size: 0.875rem;
        font-weight: 600;
        text-decoration: none;
        box-shadow: 0 4px 12px rgba(30, 64, 175, 0.2);
        transition: .2s;
    }
    
    .btn-new-course:hover {
        background: #1e3a8a;
        transform: translateY(-1px);
    }

    /* User Menu & Avatar */
    .user-menu {
        border: none;
        background: none;
        padding: 0;
        box-shadow: none;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .user-menu:hover { box-shadow: none; }

    .user-avatar {
        width: 45px;
        height: 45px;
        border-radius: 50%;
        background: #e2e8f0;
        overflow: hidden;
        flex-shrink: 0;
    }
    .user-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .user-menu {
        position: relative;
    }

    /* Dropdown Styles */
    .dropdown-menu {
        position: absolute;
        top: 110%;
        right: 0;
        background: white;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        width: 220px;
        border: 1px solid #f1f5f9;
        opacity: 0;
        visibility: hidden;
        transform: translateY(10px);
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        z-index: 1000;
    }

    .dropdown-menu.show {
        opacity: 1;
        visibility: visible;
        transform: translateY(0);
    }

    .dropdown-header {
        padding: 1rem 1.25rem;
        background: #f8fafc;
        border-radius: 12px 12px 0 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .dropdown-header strong {
        display: block;
        color: #0f172a;
        font-size: 0.9rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .dropdown-header span {
        display: block;
        color: #64748b;
        font-size: 0.75rem;
        margin-top: 0.1rem;
    }

    .dropdown-item {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem 1.25rem;
        color: #475569;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 500;
        transition: all 0.2s;
    }

    .dropdown-item:hover {
        background: #f8fafc;
        color: #2563eb;
    }

    .dropdown-item i {
        font-size: 1rem;
        width: 1.2rem;
        text-align: center;
        color: #94a3b8;
        transition: color 0.2s;
    }

    .dropdown-item:hover i {
        color: #2563eb;
    }

    .dropdown-item.text-danger {
        color: #ef4444;
    }

    .dropdown-item.text-danger:hover {
        background: #fef2f2;
        color: #dc2626;
    }

    .dropdown-item.text-danger i {
        color: #f87171;
    }

    .dropdown-item.text-danger:hover i {
        color: #dc2626;
    }

    .dropdown-divider {
        height: 1px;
        background: #f1f5f9;
        margin: 0.25rem 0;
    }    
    .user-info { 
        margin-right: 0; 
        text-align: right;
    }
    .user-name { font-size: 0.95rem; font-weight: 700; color: #1e293b; }
    .user-role { font-size: 0.8rem; color: #64748b; }


    /* Mobile Responsive */
    /* Hide mobile elements by default (desktop) */
    .header-mobile-left,
    .header-mobile-center { display: none; }
    .menu-toggle { display: none; }
    .desktop-toggle { display: none; }

    @media (max-width: 1024px) {
        :root { --sidebar-width: 0px; }
        .main-content { margin-left: 0; }
        .desktop-toggle { display: flex; margin-right: 1rem; }
        .search-container { display: none; } /* Hide search on tablet for space */
    }

    @media (max-width: 768px) {
        .header-left, .header-right { display: none !important; }
        .header-mobile-left, .header-mobile-right { display: flex; }
        .header-mobile-left { flex: 1; align-items: center; }
        .header-mobile-right { flex: 0; }
        .header-mobile-right .menu-toggle { display: flex; align-items: center; justify-content: center; }
        .mobile-title { font-size: 1.125rem; font-weight: 600; color: #0f172a; margin: 0; }
        .header { padding: 0 1rem; gap: 1rem; }
        .content { padding: 1rem; }
    }

</style>
@endpush
