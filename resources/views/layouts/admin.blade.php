@extends('layouts.app')

@section('body')
    <!-- Overlay for mobile -->
    <div class="sidebar-overlay" id="overlay"></div>

    <!-- Sidebar Component -->
    <x-sidebar role="admin" />

    <!-- Main Content -->
    <main class="main-content">
        <!-- Premium Header/Navbar -->
        @php
            $user = Auth::user();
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
                    <input type="text" class="search-input" placeholder="Cari course, jadwal, atau peserta...">
                </div>
            </div>

            {{-- Desktop: Right side --}}
            <div class="header-right">
                <div class="time-remaining">
                    <i class="fas fa-clock"></i>
                    <span>{{ now()->timezone('Asia/Jakarta')->format('H:i') }} WIB</span>
                </div>
                
                {{-- User Menu --}}
                <div class="user-menu">
                    <div class="user-info">
                        <div class="user-name">{{ $user->nama ?? 'Administrator' }}</div>
                        <div class="user-role">Admin Lab</div>
                    </div>
                    <div class="user-avatar" id="userDropdownToggle" style="cursor: pointer; position: relative;">
                        @if($user->avatar && Storage::disk('public')->exists($user->avatar))
                            <img src="{{ Storage::url($user->avatar) }}" alt="Avatar {{ $user->nama }}">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($user->nama ?? 'Admin') }}&background=4f46e5&color=fff" alt="User">
                        @endif
                    </div>

                    {{-- Dropdown Menu --}}
                    <div class="dropdown-menu" id="userDropdownMenu">
                        <div class="dropdown-header">
                            <strong>{{ $user->nama ?? 'Administrator' }}</strong>
                            <span>Admin Lab</span>
                        </div>
                        <div class="dropdown-divider"></div>
                        <a href="{{ route('admin.dashboard') }}" class="dropdown-item">
                            <i class="fas fa-home"></i> Dashboard
                        </a>
                        <a href="#" class="dropdown-item">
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
        <!-- Content Wrapper -->
        <div class="content-wrapper">
            <!-- Alert Messages -->
            @if(session('success'))
                <x-alert type="success">{{ session('success') }}</x-alert>
            @endif

            @if(session('error'))
                <x-alert type="error">{{ session('error') }}</x-alert>
            @endif

            @if($errors->any())
                <x-alert type="error">
                    <ul class="error-list">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </x-alert>
            @endif

            <!-- Page Content -->
            <div class="page-content animate-fade-in">
                @yield('content')
            </div>
        </div>

    </main>

    <script>
        // Menu Toggle for Mobile & Desktop
        const menuToggleMobile = document.getElementById('menuToggleMobile');
        const menuToggleDesktop = document.getElementById('menuToggleDesktop');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('overlay');

        if (menuToggleMobile) {
            menuToggleMobile.addEventListener('click', () => {
                sidebar.classList.toggle('active');
                overlay.classList.toggle('active');
                document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
            });
        }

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
                document.body.style.overflow = '';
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

        // Close sidebar on window resize (desktop)
        window.addEventListener('resize', () => {
            if (window.innerWidth > 1024) {
                sidebar.classList.remove('active');
                overlay.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
    </script>
@endsection

@push('styles')
<style>
/* =====================================================
   ADMIN LAYOUT STYLES
   ===================================================== */
:root {
    --header-height: 80px;
    --primary-color: #4f46e5; /* Indigo 600 */
}

.main-content {
    margin-left: var(--sidebar-width);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    background: var(--dark-100);
    transition: margin-left var(--transition-slow);
}

.content-wrapper {
    flex: 1;
    padding: 1.5rem;
    max-width: 100%;
}

.page-content {
    max-width: 1600px;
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
    border-bottom: 1px solid #e5e7eb;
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

/* User Menu & Avatar */
.user-menu {
    border: none;
    background: none;
    padding: 0;
    box-shadow: none;
    display: flex;
    align-items: center;
    gap: 0.75rem;
    position: relative;
}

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
    color: var(--primary-color);
}

.dropdown-item i {
    font-size: 1rem;
    width: 1.2rem;
    text-align: center;
    color: #94a3b8;
    transition: color 0.2s;
}

.dropdown-item:hover i {
    color: var(--primary-color);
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
.header-mobile-left,
.header-mobile-center { display: none; }
.menu-toggle { display: none; }
.desktop-toggle { display: none; }

.error-list {
    margin: 0;
    padding-left: 1.25rem;
    list-style-type: disc;
}

.error-list li {
    margin-bottom: 0.25rem;
}

.error-list li:last-child {
    margin-bottom: 0;
}

/* Sidebar Overlay */
.sidebar-overlay {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(0, 0, 0, 0.5);
    backdrop-filter: blur(4px);
    -webkit-backdrop-filter: blur(4px);
    z-index: 999;
    opacity: 0;
    transition: opacity var(--transition-base);
}

.sidebar-overlay.active {
    display: block;
    opacity: 1;
}

/* Responsive Layout */
@media (max-width: 1024px) {
    .main-content {
        margin-left: 0;
    }
    
    .content-wrapper {
        padding: 1rem;
    }
    .desktop-toggle { display: flex; margin-right: 1rem; }
    .search-container { display: none; }
}

@media (max-width: 768px) {
    .header-left, .header-right { display: none !important; }
    .header-mobile-left { display: flex; flex: 1; align-items: center; gap: 1rem; }
    .header-mobile-right { display: flex; flex: 0; }
    .menu-toggle { 
        display: flex; 
        align-items: center; 
        justify-content: center; 
        width: 40px; height: 40px; 
        border: none; background: transparent; 
        color: #475569; font-size: 1.25rem; 
        border-radius: 8px; cursor: pointer;
    }
    .mobile-title { font-size: 1.125rem; font-weight: 600; color: #0f172a; margin: 0; }
    .header { padding: 0 1rem; }
    .content-wrapper { padding: 1rem; }
}

@media (max-width: 640px) {
    .content-wrapper {
        padding: 0.75rem;
    }
}
</style>
@endpush

{{-- SweetAlert2 Integration --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Success Toast
        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                showConfirmButton: false,
                timer: 2000,
                timerProgressBar: true,
                toast: true,
                position: 'top-end',
                background: '#fff',
                iconColor: '#10b981'
            });
        @endif

        // Error Toast
        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: "{{ session('error') }}",
                showConfirmButton: true,
                confirmButtonColor: '#ef4444'
            });
        @endif

        // Validation Errors
        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Perhatian!',
                html: '<ul style="text-align: left;">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
                confirmButtonText: 'Mengerti',
                confirmButtonColor: '#ef4444'
            });
        @endif
    });
</script>
