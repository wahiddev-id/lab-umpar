@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
@php
    $hour = (int) date('H');
    if ($hour >= 5 && $hour < 12) $sapaan = 'Selamat Pagi';
    elseif ($hour >= 12 && $hour < 15) $sapaan = 'Selamat Siang';
    elseif ($hour >= 15 && $hour < 18) $sapaan = 'Selamat Sore';
    else $sapaan = 'Selamat Malam';

    $bulanMap = [
        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
    ];

    $hariMap = [
        'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
        'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu'
    ];

    $tipsAdmin = [
        'Periksa daftar pendaftaran terbaru hari ini!',
        'Pastikan data master selalu up to date!',
        'Pantau aktivitas praktikum secara berkala!',
        'Segera verifikasi pendaftaran yang masih pending!',
        'Kelola jadwal praktikum dengan cermat!',
    ];
    $tipHariIni = $tipsAdmin[array_rand($tipsAdmin)];
@endphp

<div class="admin-dashboard">
    
    {{-- ====== TOP ROW: Banner + Kalender ====== --}}
    @php
        $todayCarbon = \Carbon\Carbon::now();
        $senin = $todayCarbon->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
        $hariMingguIni = [];
        for ($i = 0; $i < 7; $i++) {
            $hariMingguIni[] = $senin->copy()->addDays($i);
        }
        $hariSingkatMap = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    @endphp

    <div class="admin-top-row">
        {{-- Kolom Kiri: Banner + Command Center --}}
        <div class="admin-top-left">
            <!-- GREETING BANNER -->
            <div class="admin-banner">
                <div class="admin-banner-top">
                    <div class="admin-banner-content">
                        <div class="admin-role-badge">
                            <i class="fas fa-user-shield"></i> Administrator
                        </div>
                        <h1>{{ $sapaan }}, {{ explode(' ', Auth::user()->nama ?? Auth::user()->name ?? 'Admin')[0] }}!</h1>
                    </div>
                    
                    <div class="admin-banner-avatar">
                        @if(Auth::user()->avatar && Storage::disk('public')->exists(Auth::user()->avatar))
                            <img src="{{ Storage::url(Auth::user()->avatar) }}" alt="Avatar" style="width: 80px; height: 80px; object-fit: cover; border-radius: 16px; border: 2px solid rgba(255,255,255,0.8); box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                        @else
                            <div class="admin-avatar-placeholder">
                                <i class="fas fa-user-cog"></i>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Tips Hari Ini -->
                <div class="admin-fun-fact-card">
                    <div class="admin-bulb-icon"><i class="fas fa-lightbulb"></i></div>
                    <div class="admin-fact-text">
                        <strong>TIPS HARI INI</strong>
                        <p>{{ $tipHariIni }}</p>
                    </div>
                </div>
            </div>

            {{-- ====== STAT CARDS ====== --}}
            <div class="admin-stats">
                <div class="admin-stat-card admin-stat-primary">
                    <div class="admin-stat-icon"><i class="fas fa-users"></i></div>
                    <div class="admin-stat-data">
                        <span class="admin-stat-val">{{ $total_peserta ?? 0 }}</span>
                        <span class="admin-stat-label">Total Peserta</span>
                    </div>
                </div>
                <div class="admin-stat-card admin-stat-emerald">
                    <div class="admin-stat-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                    <div class="admin-stat-data">
                        <span class="admin-stat-val">{{ $total_instruktur ?? 0 }}</span>
                        <span class="admin-stat-label">Total Instruktur</span>
                    </div>
                </div>
                <div class="admin-stat-card admin-stat-rose">
                    <div class="admin-stat-icon"><i class="fas fa-book"></i></div>
                    <div class="admin-stat-data">
                        <span class="admin-stat-val">{{ $total_praktikum ?? 0 }}</span>
                        <span class="admin-stat-label">Total Praktikum</span>
                    </div>
                </div>
                <div class="admin-stat-card admin-stat-amber">
                    <div class="admin-stat-icon"><i class="fas fa-file-alt"></i></div>
                    <div class="admin-stat-data">
                        <span class="admin-stat-val">{{ $total_pendaftaran ?? 0 }}</span>
                        <span class="admin-stat-label">Total Pendaftar</span>
                    </div>
                </div>
            </div>

            {{-- ====== COMMAND CENTER (AKSI CEPAT) ====== --}}
            <div class="admin-command-center">
                <div class="admin-section-title">
                    <h3><i class="fas fa-bolt"></i> Pusat Kontrol Admin</h3>
                </div>
                <div class="admin-actions-grid">
                    <a href="{{ route('admin.pendaftaran.index') }}" class="admin-action-card admin-action-amber">
                        <div class="admin-action-icon">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <div class="admin-action-text">
                            <strong>Verifikasi Pendaftaran</strong>
                            <small>Proses pendaftaran baru</small>
                        </div>
                        <i class="fas fa-chevron-right admin-action-arrow"></i>
                    </a>
                    <a href="{{ route('admin.jadwal.index') }}" class="admin-action-card admin-action-primary">
                        <div class="admin-action-icon">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div class="admin-action-text">
                            <strong>Kelola Jadwal</strong>
                            <small>Atur sesi praktikum</small>
                        </div>
                        <i class="fas fa-chevron-right admin-action-arrow"></i>
                    </a>
                    <a href="{{ route('admin.peserta.index') }}" class="admin-action-card admin-action-rose">
                        <div class="admin-action-icon">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="admin-action-text">
                            <strong>Data Peserta</strong>
                            <small>Manajemen mahasiswa praktikum</small>
                        </div>
                        <i class="fas fa-chevron-right admin-action-arrow"></i>
                    </a>
                    <a href="{{ route('admin.instruktur.index') }}" class="admin-action-card admin-action-emerald">
                        <div class="admin-action-icon">
                            <i class="fas fa-chalkboard-teacher"></i>
                        </div>
                        <div class="admin-action-text">
                            <strong>Data Instruktur</strong>
                            <small>Kelola akun instruktur</small>
                        </div>
                        <i class="fas fa-chevron-right admin-action-arrow"></i>
                    </a>
                </div>
            </div>
            
            {{-- ====== TABLE RECENT REGISTRATIONS ====== --}}
            <div class="admin-command-center stretch-last" style="padding: 0; overflow: hidden;">
                <div class="admin-section-title" style="padding: 1.25rem; margin-bottom: 0; background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%); color: white; display: flex; justify-content: space-between; align-items: center;">
                    <h3 style="color: white; margin: 0; font-size: 1.1rem; text-shadow: 0 2px 4px rgba(0,0,0,0.3);"><i class="fas fa-clock" style="color: #a5b4fc;"></i> Pendaftaran Terbaru</h3>
                    <a href="{{ route('admin.pendaftaran.index') }}" style="font-size: 0.75rem; color: #1e1b4b; font-weight: 700; text-decoration: none; background: #c7d2fe; padding: 0.4rem 1rem; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.2); transition: all 0.2s;">Lihat Semua</a>
                </div>
                <div style="overflow-x: auto; margin-top: 1rem;">
                    <table style="width: 100%; border-collapse: collapse; font-size: 0.85rem;">
                        <thead>
                            <tr style="background: #f8fafc; color: #64748b; text-transform: uppercase; font-size: 0.7rem; font-weight: 700; letter-spacing: 0.05em; text-align: left;">
                                <th style="padding: 0.75rem 1.25rem; border-bottom: 1px solid #e2e8f0; border-top: 1px solid #e2e8f0;">Tanggal</th>
                                <th style="padding: 0.75rem 1.25rem; border-bottom: 1px solid #e2e8f0; border-top: 1px solid #e2e8f0;">Peserta</th>
                                <th style="padding: 0.75rem 1.25rem; border-bottom: 1px solid #e2e8f0; border-top: 1px solid #e2e8f0;">Praktikum</th>
                                <th style="padding: 0.75rem 1.25rem; border-bottom: 1px solid #e2e8f0; border-top: 1px solid #e2e8f0;">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendaftaran_terbaru ?? [] as $p)
                                <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;" onmouseover="this.style.background='#fcfcfc'" onmouseout="this.style.background='transparent'">
                                    <td style="padding: 1rem 1.25rem;">
                                        <div style="color: #64748b; display: flex; align-items: center; gap: 0.5rem; white-space: nowrap;">
                                            <i class="far fa-calendar-alt"></i>
                                            {{ $p->tanggal_daftar ? $p->tanggal_daftar->format('d/m/Y') : ($p->created_at ? $p->created_at->format('d/m/Y') : '-') }}
                                        </div>
                                    </td>
                                    <td style="padding: 1rem 1.25rem;">
                                        <div style="display: flex; align-items: center; gap: 0.75rem;">
                                            <div style="width: 32px; height: 32px; background: linear-gradient(135deg, #e2e8f0, #cbd5e1); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; color: #475569; flex-shrink: 0;">
                                                {{ substr($p->peserta->nama ?? 'U', 0, 1) }}
                                            </div>
                                            <div style="min-width: 0;">
                                                <strong style="display: block; color: #334155; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 150px;">{{ $p->peserta->nama ?? '-' }}</strong>
                                                <span style="font-size: 0.7rem; color: #94a3b8;">{{ $p->peserta->nim ?? '-' }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td style="padding: 1rem 1.25rem;">
                                        <span style="font-weight: 600; color: #475569; background: #f1f5f9; padding: 4px 10px; border-radius: 12px; font-size: 0.75rem; white-space: nowrap;">
                                            {{ $p->praktikum->nama_praktikum ?? '-' }}
                                        </span>
                                    </td>
                                    <td style="padding: 1rem 1.25rem;">
                                        @php
                                            $badges = [
                                                'diterima' => ['bg' => '#ecfdf5', 'color' => '#059669', 'icon' => 'check-circle', 'text' => 'Diterima'],
                                                'pending'  => ['bg' => '#fff7ed', 'color' => '#ea580c', 'icon' => 'clock', 'text' => 'Pending'],
                                                'menunggu' => ['bg' => '#fff7ed', 'color' => '#ea580c', 'icon' => 'clock', 'text' => 'Pending'],
                                                'ditolak'  => ['bg' => '#fef2f2', 'color' => '#dc2626', 'icon' => 'times-circle', 'text' => 'Ditolak'],
                                            ];
                                            $st = strtolower($p->status_pendaftaran ?? $p->status ?? '');
                                            $b = $badges[$st] ?? ['bg' => '#f1f5f9', 'color' => '#64748b', 'icon' => 'info-circle', 'text' => ucfirst($st !== '' ? $st : 'Unknown')];
                                        @endphp
                                        <span style="background: {{ $b['bg'] }}; color: {{ $b['color'] }}; font-size: 0.7rem; padding: 0.35rem 0.75rem; border-radius: 20px; font-weight: 700; display: inline-flex; align-items: center; gap: 0.3rem; white-space: nowrap; box-shadow: 0 1px 2px rgba(0,0,0,0.05);">
                                            <i class="fas fa-{{ $b['icon'] }}"></i> {{ $b['text'] }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" style="padding: 3rem 1.25rem; text-align: center; color: #94a3b8;">
                                        <i class="fas fa-inbox" style="font-size: 2rem; color: #cbd5e1; margin-bottom: 0.5rem; display: block;"></i>
                                        <p style="margin: 0; font-weight: 500;">Belum ada pendaftaran terbaru</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        {{-- Kolom Kanan: Kalender + Statistik Mini --}}
        <div class="admin-top-right">
            {{-- Kartu Kalender Mingguan --}}
            <div class="admin-calendar-card">
                <div class="admin-cal-header">
                    <h4><i class="far fa-calendar-alt"></i> {{ $bulanMap[(int)date('n')] }} {{ date('Y') }}</h4>
                </div>
                <div class="admin-cal-days">
                    @foreach($hariMingguIni as $idx => $d)
                        <div class="admin-cal-day {{ $d->isToday() ? 'is-today' : '' }}">
                            <span class="admin-cal-label">{{ $hariSingkatMap[$idx] }}</span>
                            <span class="admin-cal-date">{{ $d->format('d') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Pintasan Pengaturan --}}
            <div class="admin-today-card">
                <div class="admin-today-header">
                    <h4><i class="fas fa-cog"></i> Master Data</h4>
                </div>
                <div style="display: flex; flex-direction: column; gap: 0.5rem;">
                    <a href="{{ route('admin.ruangan.index') }}" style="display: flex; align-items: center; padding: 0.75rem; background: #f8fafc; border-radius: 12px; text-decoration: none; color: #334155; transition: all 0.2s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='#f8fafc'">
                        <div style="width: 32px; height: 32px; background: white; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #4f46e5; margin-right: 0.75rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                            <i class="fas fa-door-open"></i>
                        </div>
                        <div style="flex: 1;">
                            <strong style="display: block; font-size: 0.8rem; margin-bottom: 0.1rem;">Data Ruangan</strong>
                            <span style="font-size: 0.65rem; color: #94a3b8;">Kelola ruangan lab</span>
                        </div>
                        <i class="fas fa-chevron-right" style="font-size: 0.7rem; color: #cbd5e1;"></i>
                    </a>
                    
                    <a href="{{ route('admin.kelas.index') }}" style="display: flex; align-items: center; padding: 0.75rem; background: #f8fafc; border-radius: 12px; text-decoration: none; color: #334155; transition: all 0.2s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='#f8fafc'">
                        <div style="width: 32px; height: 32px; background: white; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #4f46e5; margin-right: 0.75rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                            <i class="fas fa-layer-group"></i>
                        </div>
                        <div style="flex: 1;">
                            <strong style="display: block; font-size: 0.8rem; margin-bottom: 0.1rem;">Data Kelas</strong>
                            <span style="font-size: 0.65rem; color: #94a3b8;">Kelola kelas mahasiswa</span>
                        </div>
                        <i class="fas fa-chevron-right" style="font-size: 0.7rem; color: #cbd5e1;"></i>
                    </a>
                    
                    <a href="{{ route('admin.periode.index') }}" style="display: flex; align-items: center; padding: 0.75rem; background: #f8fafc; border-radius: 12px; text-decoration: none; color: #334155; transition: all 0.2s;" onmouseover="this.style.background='#f1f5f9'" onmouseout="this.style.background='#f8fafc'">
                        <div style="width: 32px; height: 32px; background: white; border-radius: 8px; display: flex; align-items: center; justify-content: center; color: #d97706; margin-right: 0.75rem; box-shadow: 0 1px 3px rgba(0,0,0,0.05);">
                            <i class="fas fa-calendar-alt"></i>
                        </div>
                        <div style="flex: 1;">
                            <strong style="display: block; font-size: 0.8rem; margin-bottom: 0.1rem;">Periode Akademik</strong>
                            <span style="font-size: 0.65rem; color: #94a3b8;">Atur periode aktif</span>
                        </div>
                        <i class="fas fa-chevron-right" style="font-size: 0.7rem; color: #cbd5e1;"></i>
                    </a>
                </div>
            </div>
            
            {{-- Quick Links to CMS --}}
            <div class="admin-today-card">
                <div class="admin-today-header">
                    <h4><i class="fas fa-laptop-code"></i> Konten Publik</h4>
                </div>
                <div style="display: flex; flex-direction: column; gap: 0.5rem; justify-content: center;">
                    <a href="{{ route('admin.news.index') }}" style="background: #f1f5f9; padding: 0.7rem 1rem; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; text-decoration: none; color: #334155; font-size: 0.8rem; font-weight: 600; transition: background 0.2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                        <span><i class="far fa-newspaper" style="color: #64748b; margin-right: 0.4rem;"></i> Berita Utama</span>
                        <i class="fas fa-external-link-alt" style="font-size: 0.7rem; color: #94a3b8;"></i>
                    </a>
                    <a href="{{ route('admin.announcements.index') }}" style="background: #f1f5f9; padding: 0.7rem 1rem; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; text-decoration: none; color: #334155; font-size: 0.8rem; font-weight: 600; transition: background 0.2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                        <span><i class="fas fa-bullhorn" style="color: #64748b; margin-right: 0.4rem;"></i> Pengumuman</span>
                        <i class="fas fa-external-link-alt" style="font-size: 0.7rem; color: #94a3b8;"></i>
                    </a>
                    <a href="{{ route('admin.laboratories.index') }}" style="background: #f1f5f9; padding: 0.7rem 1rem; border-radius: 10px; display: flex; justify-content: space-between; align-items: center; text-decoration: none; color: #334155; font-size: 0.8rem; font-weight: 600; transition: background 0.2s;" onmouseover="this.style.background='#e2e8f0'" onmouseout="this.style.background='#f1f5f9'">
                        <span><i class="fas fa-flask" style="color: #64748b; margin-right: 0.4rem;"></i> Profil Lab</span>
                        <i class="fas fa-external-link-alt" style="font-size: 0.7rem; color: #94a3b8;"></i>
                    </a>
                </div>
            </div>

            {{-- Pintasan Aksi Cepat --}}
            <div class="admin-today-card" style="flex: 1; display: flex; flex-direction: column;">
                <div class="admin-today-header" style="margin-bottom: 0.75rem;">
                    <h4><i class="fas fa-bolt"></i> Aksi Cepat</h4>
                </div>
                
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 0.75rem; flex: 1;">
                    <a href="{{ route('admin.praktikum.create') ?? '#' }}" style="background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%); border: 1px solid #fde68a; border-radius: 16px; text-decoration: none; color: #92400e; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.75rem; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer;" onmouseover="this.style.background='#fef3c7'; this.style.transform='scale(1.02)';" onmouseout="this.style.background='linear-gradient(135deg, #fef3c7 0%, #fde68a 100%)'; this.style.transform='scale(1)';">
                        <div style="width: 50px; height: 50px; border-radius: 50%; background: white; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 6px rgba(217,119,6,0.1); font-size: 1.5rem; color: #d97706; transition: inherit;">
                            <i class="fas fa-microscope"></i>
                        </div>
                        <div style="text-align: center;">
                            <strong style="display: block; font-size: 0.85rem; margin-bottom: 0.1rem;">Buka Kelas</strong>
                            <span style="font-size: 0.65rem; opacity: 0.8; color: #b45309;">Praktikum</span>
                        </div>
                    </a>
                    
                    <a href="{{ route('admin.announcements.create') ?? '#' }}" style="background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%); border: 1px solid #bae6fd; border-radius: 16px; text-decoration: none; color: #075985; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.75rem; transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1); cursor: pointer;" onmouseover="this.style.background='#e0f2fe'; this.style.transform='scale(1.02)';" onmouseout="this.style.background='linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%)'; this.style.transform='scale(1)';">
                        <div style="width: 50px; height: 50px; border-radius: 50%; background: white; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 6px rgba(2,132,199,0.1); font-size: 1.5rem; color: #0284c7; transition: inherit;">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <div style="text-align: center;">
                            <strong style="display: block; font-size: 0.85rem; margin-bottom: 0.1rem;">Buat Info</strong>
                            <span style="font-size: 0.65rem; opacity: 0.8; color: #0369a1;">Pengumuman</span>
                        </div>
                    </a>
                </div>
            </div>
            
        </div>
    </div>
</div>

@endsection

@push('styles')
<style>
    /* ===================================================
       ADMIN DASHBOARD — INDIGO THEME
       Sama dengan instruktur/mahasiswa tapi warna Admin
       =================================================== */

    .admin-dashboard {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #1e293b;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* -------- TOP ROW -------- */
    .admin-top-row {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 1.25rem;
        margin-bottom: 1.5rem;
    }

    .admin-top-left {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    /* ===================================
       BANNER — Indigo-600 Gradient
       =================================== */
    .admin-banner {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        border-radius: 24px;
        padding: 2rem 2rem 0;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
        border: 1px solid #4338ca;
        min-height: 200px;
    }

    .admin-banner::before {
        content: '';
        position: absolute;
        top: -100px;
        right: -50px;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(255,255,255,0.15) 0%, transparent 70%);
        border-radius: 50%;
    }

    .admin-banner-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        z-index: 2;
        margin-bottom: 1.25rem;
    }

    .admin-banner-content {
        flex: 1;
        min-width: 0;
    }

    .admin-role-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255, 255, 255, 0.2);
        color: #ffffff;
        padding: 0.4rem 1rem;
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 700;
        margin-bottom: 1rem;
        box-shadow: none;
        backdrop-filter: blur(4px);
    }

    .admin-banner-content h1 {
        font-size: 2rem;
        font-weight: 800;
        color: #ffffff;
        margin: 0;
        line-height: 1.3;
    }

    /* Avatar Photo Placeholder */
    .admin-banner-avatar {
        flex-shrink: 0;
        margin-left: 1.5rem;
    }

    .admin-avatar-placeholder {
        width: 80px;
        height: 80px;
        border-radius: 16px;
        background: linear-gradient(135deg, #f1f5f9, #e2e8f0);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: #94a3b8;
        border: 2px dashed #cbd5e1;
        transition: all 0.2s;
    }

    .admin-avatar-placeholder:hover {
        border-color: #94a3b8;
        color: #64748b;
    }

    /* Tips Card */
    .admin-fun-fact-card {
        background: rgba(255, 255, 255, 0.85);
        padding: 0.85rem 2rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        backdrop-filter: blur(10px);
        border-top: 1px solid rgba(255, 255, 255, 0.6);
        margin: 0 -2rem;
        z-index: 2;
    }

    .admin-bulb-icon {
        font-size: 1.3rem;
        flex-shrink: 0;
        line-height: 1;
        color: #f59e0b;
    }

    .admin-fact-text strong {
        display: block;
        font-size: 0.72rem;
        color: #64748b;
        margin-bottom: 0.15rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .admin-fact-text p {
        font-size: 0.85rem;
        font-weight: 600;
        color: #334155;
        margin: 0;
        line-height: 1.4;
    }

    /* ===================================
       STAT CARDS â€” 4-kolom horizontal
       =================================== */
    .admin-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.75rem;
    }

    .admin-stat-card {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 1rem;
        border-radius: 14px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid transparent;
        position: relative;
        overflow: hidden;
    }

    .admin-stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        width: 60px;
        height: 60px;
        background: rgba(255,255,255,0.1);
        border-radius: 50%;
        transform: translate(20px, -20px);
    }

    .admin-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    }

    .admin-stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: rgba(255,255,255,0.25);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .admin-stat-data {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .admin-stat-val {
        font-weight: 800;
        font-size: 1.3rem;
        line-height: 1.2;
    }

    .admin-stat-label {
        font-size: 0.68rem;
        font-weight: 600;
        opacity: 0.8;
        white-space: nowrap;
    }

    .admin-stat-primary {
        background: linear-gradient(135deg, #4f46e5, #6366f1);
        color: #fff;
    }

    .admin-stat-emerald {
        background: linear-gradient(135deg, #059669, #10b981);
        color: #fff;
    }

    .admin-stat-rose {
        background: linear-gradient(135deg, #e11d48, #f43f5e); /* Rose 600 - 500 */
        color: #fff;
    }

    .admin-stat-amber {
        background: linear-gradient(135deg, #d97706, #f59e0b);
        color: #fff;
    }

    /* ===================================
       COMMAND CENTER â€” Pusat Kontrol
       =================================== */
    .admin-command-center {
        background: white;
        border-radius: 16px;
        padding: 1.25rem;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    }

    .admin-command-center.stretch-last {
        flex: 1;
        display: flex;
        flex-direction: column;
    }

    .admin-section-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .admin-section-title h3 {
        font-size: 1rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .admin-section-title h3 i {
        color: #4f46e5;
        font-size: 0.9rem;
    }

    .admin-actions-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.65rem;
    }

    .admin-action-card {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        padding: 0.85rem 1rem;
        border-radius: 12px;
        text-decoration: none;
        color: #0f172a;
        background: #f4f7fb; 
        border: 1px solid #e2e8f0;
        border-left-width: 4px;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .admin-action-card:hover {
        background: #ffffff;
        border-color: #cbd5e1;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08); /* Hover effect yang hidup */
        transform: translateY(-3px);
    }

    .admin-action-card:hover .admin-action-arrow {
        color: #4f46e5;
        transform: translateX(4px);
    }

    .admin-action-icon {
        width: 52px; 
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    .admin-action-card:hover .admin-action-icon {
        transform: scale(1.05);
    }

    /* Warna Enterprise Border dan Icon Background */
    .admin-action-primary { border-left-color: #4f46e5; }
    .admin-action-primary .admin-action-icon { background: #eef2ff; color: #4f46e5; }

    .admin-action-rose { border-left-color: #e11d48; }
    .admin-action-rose .admin-action-icon { background: #fff1f2; color: #e11d48; }

    .admin-action-amber { border-left-color: #d97706; }
    .admin-action-amber .admin-action-icon { background: #fffbeb; color: #d97706; }

    .admin-action-emerald { border-left-color: #059669; }
    .admin-action-emerald .admin-action-icon { background: #ecfdf5; color: #059669; }

    .admin-action-text {
        flex: 1;
        min-width: 0;
    }

    .admin-action-text strong {
        display: block;
        font-size: 0.82rem;
        font-weight: 700;
        margin-bottom: 0.1rem;
    }

    .admin-action-text small {
        display: block;
        font-size: 0.68rem;
        color: #94a3b8;
        font-weight: 500;
    }

    .admin-action-arrow {
        color: #cbd5e1;
        font-size: 0.7rem;
        transition: all 0.2s;
        flex-shrink: 0;
    }

    /* ===================================
       KOLOM KANAN â€” Kalender & Jadwal
       =================================== */
    .admin-top-right {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    /* --- Kalender Mingguan --- */
    .admin-calendar-card {
        background: white;
        border: 1px solid #f1f5f9;
        border-radius: 16px;
        padding: 1rem;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    }

    .admin-cal-header {
        margin-bottom: 0.6rem;
    }

    .admin-cal-header h4 {
        font-size: 0.85rem;
        font-weight: 700;
        margin: 0;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }

    .admin-cal-header h4 i {
        color: #4f46e5;
    }

    .admin-cal-days {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 0;
    }

    .admin-cal-day {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.25rem;
        padding: 0.3rem 0;
        border-radius: 10px;
        transition: all 0.2s;
        cursor: default;
    }

    .admin-cal-label {
        font-size: 0.6rem;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }

    .admin-cal-date {
        width: 28px;
        height: 28px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 0.78rem;
        font-weight: 600;
        color: #334155;
        transition: all 0.2s;
    }

    .admin-cal-day.is-today .admin-cal-label {
        color: #4f46e5;
    }

    .admin-cal-day.is-today .admin-cal-date {
        background: linear-gradient(135deg, #6366f1, #4f46e5);
        color: white;
        font-weight: 700;
        box-shadow: 0 3px 10px rgba(79, 70, 229, 0.35);
    }

    .admin-cal-day:not(.is-today):hover {
        background: #f8fafc;
    }

    .admin-cal-day:not(.is-today):hover .admin-cal-date {
        background: #f1f5f9;
    }

    /* --- Jadwal Hari Ini / Card Kanan --- */
    .admin-today-card {
        background: white;
        border: 1px solid #f1f5f9;
        border-radius: 16px;
        padding: 1.25rem 1rem;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        display: flex;
        flex-direction: column;
    }

    .admin-today-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
    }

    .admin-today-header h4 {
        font-size: 0.82rem;
        font-weight: 700;
        margin: 0;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }

    .admin-today-header h4 i {
        color: #4f46e5;
    }

    /* ===================================
       RESPONSIVE ADJUSTMENTS
       =================================== */
    @media (max-width: 992px) {
        .admin-top-row {
            grid-template-columns: 1fr; /* Stack columns */
        }
        
        .admin-stats {
            grid-template-columns: repeat(2, 1fr); /* 2x2 grid on medium screens */
        }
    }

    @media (max-width: 640px) {
        .admin-stats {
            grid-template-columns: 1fr; /* 1 column on small screens */
        }
        
        .admin-actions-grid {
            grid-template-columns: 1fr;
        }

        .admin-banner {
            padding: 1.5rem 1.5rem 0;
        }
        
        .admin-banner-top {
            flex-direction: column;
            gap: 1rem;
        }
    }
</style>
@endpush
