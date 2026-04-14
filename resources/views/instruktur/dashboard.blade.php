@extends('layouts.instruktur')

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

    $tipsLab = [
        'Jangan lupa periksa kembali modul praktikum sebelum mengajar! 📖',
        'Pastikan absensi mahasiswa tercatat dengan baik! 📋',
        'Ciptakan suasana diskusi yang interaktif! 💡',
        'Periksa kesiapan alat dan bahan lab sebelum kelas dimulai! 🔬',
        'Berikan feedback yang membangun pada laporan praktikum mahasiswa! ✍️',
    ];
    $tipHariIni = $tipsLab[array_rand($tipsLab)];
@endphp

<div class="ins-dashboard">
    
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

    <div class="ins-top-row">
        {{-- Kolom Kiri: Banner + Command Center --}}
        <div class="ins-top-left">
            <!-- GREETING BANNER -->
        <div class="ins-banner">
            <div class="ins-banner-top">
                <div class="ins-banner-content">
                    <div class="ins-role-badge">
                        <i class="fas fa-flask"></i> Instruktur Lab
                    </div>
                    <h1>{{ $sapaan }}, {{ explode(' ', Auth::user()->name ?? 'Instruktur')[0] }}!</h1>
                </div>
                
                <div class="ins-banner-avatar">
                    @if(Auth::user()->avatar && Storage::disk('public')->exists(Auth::user()->avatar))
                        <img src="{{ Storage::url(Auth::user()->avatar) }}" alt="Avatar" style="width: 80px; height: 80px; object-fit: cover; border-radius: 16px; border: 2px solid rgba(255,255,255,0.8); box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                    @else
                        <div class="ins-avatar-placeholder">
                            <i class="fas fa-user"></i>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Tips Hari Ini -->
            <div class="ins-fun-fact-card">
                <div class="ins-bulb-icon">💡</div>
                <div class="ins-fact-text">
                    <strong>TIPS HARI INI</strong>
                    <p>Pastikan presensi pertemuan diisi tepat waktu! 📝</p>
                </div>
            </div>
        </div>

            {{-- ====== STAT CARDS ====== --}}
            <div class="ins-stats">
                <div class="ins-stat-card ins-stat-green">
                    <div class="ins-stat-icon"><i class="fas fa-calendar-alt"></i></div>
                    <div class="ins-stat-data">
                        <span class="ins-stat-val">{{ $jadwal_aktif ?? 0 }}</span>
                        <span class="ins-stat-label">Jadwal Aktif</span>
                    </div>
                </div>
                <div class="ins-stat-card ins-stat-blue">
                    <div class="ins-stat-icon"><i class="fas fa-users"></i></div>
                    <div class="ins-stat-data">
                        <span class="ins-stat-val">{{ $total_peserta ?? 0 }}</span>
                        <span class="ins-stat-label">Total Peserta</span>
                    </div>
                </div>
                <div class="ins-stat-card ins-stat-purple">
                    <div class="ins-stat-icon"><i class="fas fa-clipboard-check"></i></div>
                    <div class="ins-stat-data">
                        <span class="ins-stat-val">{{ $total_sesi ?? 0 }}</span>
                        <span class="ins-stat-label">Sesi Pertemuan</span>
                    </div>
                </div>
                <div class="ins-stat-card ins-stat-orange">
                    <div class="ins-stat-icon"><i class="fas fa-hourglass-half"></i></div>
                    <div class="ins-stat-data">
                        <span class="ins-stat-val">{{ $pendaftaran_menunggu ?? 0 }}</span>
                        <span class="ins-stat-label">Pending</span>
                    </div>
                </div>
            </div>

            {{-- ====== COMMAND CENTER (AKSI CEPAT) ====== --}}
            <div class="ins-command-center">
                <div class="ins-section-title">
                    <h3><i class="fas fa-bolt"></i> Pusat Kontrol</h3>
                </div>
                <div class="ins-actions-grid">
                    <a href="{{ route('instruktur.absensi.index') }}" class="ins-action-card ins-action-teal">
                        <div class="ins-action-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <div class="ins-action-text">
                            <strong>Input Absensi</strong>
                            <small>Rekam kehadiran mahasiswa</small>
                        </div>
                        <i class="fas fa-chevron-right ins-action-arrow"></i>
                    </a>
                    <a href="{{ route('instruktur.nilai.index') }}" class="ins-action-card ins-action-indigo">
                        <div class="ins-action-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="ins-action-text">
                            <strong>Input Nilai</strong>
                            <small>Masukkan nilai praktikum</small>
                        </div>
                        <i class="fas fa-chevron-right ins-action-arrow"></i>
                    </a>
                    <a href="{{ route('instruktur.modul.index') }}" class="ins-action-card ins-action-amber">
                        <div class="ins-action-icon">
                            <i class="fas fa-book-open"></i>
                        </div>
                        <div class="ins-action-text">
                            <strong>Upload Modul</strong>
                            <small>Unggah materi praktikum</small>
                        </div>
                        <i class="fas fa-chevron-right ins-action-arrow"></i>
                    </a>
                    <a href="{{ route('instruktur.absensi.index') }}" class="ins-action-card ins-action-emerald">
                        <div class="ins-action-icon">
                            <i class="fas fa-calendar-plus"></i>
                        </div>
                        <div class="ins-action-text">
                            <strong>Buat Sesi</strong>
                            <small>Tambah sesi pertemuan baru</small>
                        </div>
                        <i class="fas fa-chevron-right ins-action-arrow"></i>
                    </a>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Kalender + Jadwal Hari Ini --}}
        <div class="ins-top-right">
            {{-- Kartu Kalender Mingguan --}}
            <div class="ins-calendar-card">
                <div class="ins-cal-header">
                    <h4><i class="far fa-calendar-alt"></i> {{ $bulanMap[(int)date('n')] }} {{ date('Y') }}</h4>
                </div>
                <div class="ins-cal-days">
                    @foreach($hariMingguIni as $idx => $d)
                        <div class="ins-cal-day {{ $d->isToday() ? 'is-today' : '' }}">
                            <span class="ins-cal-label">{{ $hariSingkatMap[$idx] }}</span>
                            <span class="ins-cal-date">{{ $d->format('d') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Jadwal Mengajar Hari Ini --}}
            @php
                $hariIni = $hariMap[date('l')] ?? date('l');
                $jadwalHariIni = $jadwal->filter(function($j) use ($hariIni) {
                    return strtolower($j->hari) === strtolower($hariIni);
                });
            @endphp
            <div class="ins-today-card">
                <div class="ins-today-header">
                    <h4><i class="fas fa-chalkboard-teacher"></i> Mengajar Hari Ini</h4>
                    <span class="ins-today-badge">{{ $hariIni }}</span>
                </div>
                
                <div class="ins-today-list">
                    @forelse($jadwalHariIni as $jh)
                        <div class="ins-today-item">
                            <div class="ins-today-time">
                                <span>{{ \Carbon\Carbon::parse($jh->jam_mulai)->format('H:i') }}</span>
                            </div>
                            <div class="ins-today-info">
                                <strong>{{ $jh->mata_kuliah ?? '-' }}</strong>
                                <small><i class="fas fa-door-open"></i> {{ $jh->ruangan->nama_ruangan ?? '-' }}</small>
                                <small><i class="fas fa-layer-group"></i> Kelas {{ $jh->kelas->nama_kelas ?? '-' }}</small>
                            </div>
                        </div>
                    @empty
                        <div class="ins-today-empty">
                            <i class="fas fa-mug-hot"></i>
                            <p>Tidak ada jadwal mengajar hari ini</p>
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Ringkasan Peserta per Kelas (Carousel) --}}
            <div class="ins-today-card ins-peserta-carousel-card">
                <div class="ins-today-header">
                    <h4><i class="fas fa-chart-pie"></i> Peserta per Kelas</h4>
                    @if($jadwal->count() > 1)
                        <div class="ins-carousel-nav">
                            <button id="ins-carousel-prev" class="ins-carousel-btn"><i class="fas fa-chevron-left"></i></button>
                            <button id="ins-carousel-next" class="ins-carousel-btn"><i class="fas fa-chevron-right"></i></button>
                        </div>
                    @endif
                </div>
                
                <div class="ins-carousel-wrapper" id="ins-peserta-carousel">
                    @forelse($jadwal as $index => $jw)
                        @php
                            $jumlahPeserta = \App\Models\PendaftaranPraktikum::where('kelas_id', $jw->kelas_id)->where('praktikum_id', $jw->praktikum_id)->where('status', 'diterima')->count();
                        @endphp
                        <div class="ins-carousel-item {{ $index === 0 ? 'active' : '' }}">
                            <div class="ins-peserta-info">
                                <strong>{{ $jw->mata_kuliah ?? '-' }}</strong>
                                <small>{{ $jw->praktikum->nama_praktikum ?? '-' }} <span class="ins-row-kelas-badge">Kelas {{ $jw->kelas->nama_kelas ?? '-' }}</span></small>
                            </div>
                            <div class="ins-peserta-count">
                                <span class="ins-count-badge">{{ $jumlahPeserta }}</span>
                                <small>peserta</small>
                            </div>
                        </div>
                    @empty
                        <div class="ins-today-empty">
                            <i class="fas fa-users-slash"></i>
                            <p>Belum ada data kelas</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    {{-- ====== KELAS YANG DIAMPU ====== --}}
    <div class="ins-classes-section">
        <div class="ins-section-title">
            <h3><i class="fas fa-chalkboard"></i> Kelas yang Diampu</h3>
            <span class="ins-class-count">{{ $jadwal->count() }} Kelas</span>
        </div>

        <div class="ins-classes-list">
            @forelse($jadwal as $j)
                <div class="ins-class-row">
                    <div class="ins-row-left">
                        <div class="ins-row-icon" style="background: {{ ['#ecfeff','#e0f2fe','#ecfdf5','#ede9fe','#fffbeb'][$loop->index % 5] }}; color: {{ ['#0e7490','#0f4c75','#059669','#7c3aed','#d97706'][$loop->index % 5] }};">
                            <i class="fas fa-flask"></i>
                        </div>
                        <div class="ins-row-info">
                            <h4>{{ $j->mata_kuliah ?? '-' }}</h4>
                            <p>{{ $j->praktikum->nama_praktikum ?? '-' }} <span class="ins-row-kelas-badge">Kelas {{ $j->kelas->nama_kelas ?? '-' }}</span></p>
                        </div>
                    </div>
                    
                    <div class="ins-row-center">
                        <div class="ins-row-meta">
                            <span class="ins-meta-time"><i class="fas fa-clock"></i> {{ $j->hari ?? '-' }}, {{ $j->jam_mulai ?? '-' }} - {{ $j->jam_selesai ?? '-' }}</span>
                            <span class="ins-meta-room"><i class="fas fa-door-open"></i> {{ $j->ruangan->nama_ruangan ?? '-' }}</span>
                            <span class="ins-meta-session"><i class="fas fa-layer-group"></i> {{ $j->sesi->count() ?? 0 }} Sesi</span>
                        </div>
                    </div>

                    <div class="ins-row-right">
                        <a href="{{ route('instruktur.absensi.index') }}?jadwal_id={{ $j->id }}" class="ins-btn-course">
                            Kelola Kelas <i class="fas fa-chevron-right"></i>
                        </a>
                    </div>
                </div>
            @empty
                <div class="ins-empty-state">
                    <div class="ins-empty-icon">
                        <i class="fas fa-chalkboard"></i>
                    </div>
                    <h4>Belum Ada Jadwal Mengajar</h4>
                    <p>Jadwal praktikum akan muncul setelah admin menetapkan Anda sebagai instruktur.</p>
                </div>
            @endforelse
        </div>
    </div>

</div>

@endsection

@push('styles')
<style>
    /* ===================================================
       INSTRUKTUR DASHBOARD — NAVY-TEAL THEME
       Bahasa desain yang sama, identitas visual yang beda
       =================================================== */

    /* -------- ROOT & CONTAINER -------- */
    .ins-dashboard {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #1e293b;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* -------- TOP ROW -------- */
    .ins-top-row {
        display: grid;
        grid-template-columns: 1fr 300px;
        gap: 1.25rem;
        margin-bottom: 1.5rem;
    }

    .ins-top-left {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    /* ===================================
       BANNER — Solid Green Gradient
       =================================== */
    .ins-banner {
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 24px;
        padding: 2rem 2rem 0;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
        border: 1px solid #059669;
        min-height: 200px;
    }

    .ins-banner::before {
        content: '';
        position: absolute;
        top: -100px;
        right: -50px;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(34,197,94,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }

    .ins-banner-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        z-index: 2;
        margin-bottom: 1.25rem;
    }

    .ins-banner-content {
        flex: 1;
        min-width: 0;
    }

    .ins-role-badge {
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

    .ins-banner-content h1 {
        font-size: 2rem;
        font-weight: 800;
        color: #ffffff;
        margin: 0;
        line-height: 1.3;
    }

    /* Avatar Photo Placeholder */
    .ins-banner-avatar {
        flex-shrink: 0;
        margin-left: 1.5rem;
    }

    .ins-avatar-placeholder {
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

    .ins-avatar-placeholder:hover {
        border-color: #94a3b8;
        color: #64748b;
    }

    /* Tips Card — full-width bottom strip */
    .ins-fun-fact-card {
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

    .ins-bulb-icon {
        font-size: 1.3rem;
        flex-shrink: 0;
        line-height: 1;
    }

    .ins-fact-text strong {
        display: block;
        font-size: 0.72rem;
        color: #64748b;
        margin-bottom: 0.15rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .ins-fact-text p {
        font-size: 0.85rem;
        font-weight: 600;
        color: #334155;
        margin: 0;
        line-height: 1.4;
    }

    /* ===================================
       STAT CARDS — 4-kolom horizontal
       =================================== */
    .ins-stats {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.75rem;
    }

    .ins-stat-card {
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

    .ins-stat-card::before {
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

    .ins-stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.12);
    }

    .ins-stat-icon {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
    }

    .ins-stat-data {
        display: flex;
        flex-direction: column;
        min-width: 0;
    }

    .ins-stat-val {
        font-weight: 800;
        font-size: 1.3rem;
        line-height: 1.2;
    }

    .ins-stat-label {
        font-size: 0.68rem;
        font-weight: 600;
        opacity: 0.8;
        white-space: nowrap;
    }

    .ins-stat-green {
        background: linear-gradient(135deg, #10b981, #22c55e);
        color: #fff;
    }

    .ins-stat-blue {
        background: linear-gradient(135deg, #2563eb, #3b82f6);
        color: #fff;
    }

    .ins-stat-purple {
        background: linear-gradient(135deg, #7c3aed, #8b5cf6);
        color: #fff;
    }

    .ins-stat-orange {
        background: linear-gradient(135deg, #d97706, #f59e0b);
        color: #fff;
    }

    /* ===================================
       COMMAND CENTER — Pusat Kontrol
       =================================== */
    .ins-command-center {
        background: white;
        border-radius: 16px;
        padding: 1.25rem;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    }

    .ins-section-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .ins-section-title h3 {
        font-size: 1rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .ins-section-title h3 i {
        color: #059669;
        font-size: 0.9rem;
    }

    .ins-actions-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.65rem;
    }

    .ins-action-card {
        display: flex;
        align-items: center;
        gap: 0.85rem;
        padding: 0.85rem 1rem;
        border-radius: 12px;
        text-decoration: none;
        color: #0f172a;
        background: #f4f7fb; /* Sedikit lebih gelap dari putih agar tidak menyatu dengan background */
        border: 1px solid #e2e8f0;
        border-left-width: 4px; /* Enterprise accent border */
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        position: relative;
        overflow: hidden;
    }

    .ins-action-card:hover {
        background: #ffffff;
        border-color: #cbd5e1;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08); /* Hover effect yang hidup */
        transform: translateY(-3px);
    }

    .ins-action-card:hover .ins-action-arrow {
        color: #059669;
        transform: translateX(4px);
    }

    .ins-action-icon {
        width: 52px; /* Ukuran icon diperbesar */
        height: 52px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    .ins-action-card:hover .ins-action-icon {
        transform: scale(1.05); /* Membesar saat hover */
    }

    /* Warna Enterprise Border dan Icon Background */
    .ins-action-teal { border-left-color: #059669; }
    .ins-action-teal .ins-action-icon { background: #dcfce7; color: #059669; }

    .ins-action-indigo { border-left-color: #4f46e5; }
    .ins-action-indigo .ins-action-icon { background: #eef2ff; color: #4f46e5; }

    .ins-action-amber { border-left-color: #d97706; }
    .ins-action-amber .ins-action-icon { background: #fffbeb; color: #d97706; }

    .ins-action-emerald { border-left-color: #059669; }
    .ins-action-emerald .ins-action-icon { background: #ecfdf5; color: #059669; }

    .ins-action-text {
        flex: 1;
        min-width: 0;
    }

    .ins-action-text strong {
        display: block;
        font-size: 0.82rem;
        font-weight: 700;
        margin-bottom: 0.1rem;
    }

    .ins-action-text small {
        display: block;
        font-size: 0.68rem;
        color: #94a3b8;
        font-weight: 500;
    }

    .ins-action-arrow {
        color: #cbd5e1;
        font-size: 0.7rem;
        transition: all 0.2s;
        flex-shrink: 0;
    }

    /* ===================================
       KOLOM KANAN — Kalender & Jadwal
       =================================== */
    .ins-top-right {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    /* --- Kalender Mingguan --- */
    .ins-calendar-card {
        background: white;
        border: 1px solid #f1f5f9;
        border-radius: 16px;
        padding: 1rem;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
    }

    .ins-cal-header {
        margin-bottom: 0.6rem;
    }

    .ins-cal-header h4 {
        font-size: 0.85rem;
        font-weight: 700;
        margin: 0;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }

    .ins-cal-header h4 i {
        color: #059669;
    }

    .ins-cal-days {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 0;
    }

    .ins-cal-day {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.25rem;
        padding: 0.3rem 0;
        border-radius: 10px;
        transition: all 0.2s;
        cursor: default;
    }

    .ins-cal-label {
        font-size: 0.6rem;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }

    .ins-cal-date {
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

    .ins-cal-day.is-today .ins-cal-label {
        color: #059669;
    }

    .ins-cal-day.is-today .ins-cal-date {
        background: linear-gradient(135deg, #22c55e, #10b981);
        color: white;
        font-weight: 700;
        box-shadow: 0 3px 10px rgba(16, 185, 129, 0.35);
    }

    .ins-cal-day:not(.is-today):hover {
        background: #f8fafc;
    }

    .ins-cal-day:not(.is-today):hover .ins-cal-date {
        background: #f1f5f9;
    }

    /* --- Jadwal Hari Ini --- */
    .ins-today-card {
        background: white;
        border: 1px solid #f1f5f9;
        border-radius: 16px;
        padding: 1.25rem 1rem;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        flex: 1;
    }

    .ins-today-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
    }

    .ins-today-header h4 {
        font-size: 0.82rem;
        font-weight: 700;
        margin: 0;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }

    .ins-today-header h4 i {
        color: #059669;
    }

    .ins-today-badge {
        font-size: 0.65rem;
        font-weight: 700;
        background: #dcfce7;
        color: #059669;
        padding: 0.2rem 0.5rem;
        border-radius: 6px;
    }

    .ins-today-list {
        display: flex;
        flex-direction: column;
        max-height: 280px;
        overflow-y: auto;
        padding-right: 0.25rem;
    }

    /* Custom Scrollbar for Today List */
    .ins-today-list::-webkit-scrollbar {
        width: 4px;
    }
    .ins-today-list::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 4px;
    }
    .ins-today-list::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 4px;
    }
    .ins-today-list::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .ins-today-item {
        display: flex;
        align-items: flex-start;
        gap: 0.6rem;
        padding: 0.6rem 0;
        border-bottom: 1px solid #f8fafc;
    }

    .ins-today-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .ins-today-time span {
        display: inline-block;
        background: linear-gradient(135deg, #22c55e, #10b981);
        color: white;
        font-size: 0.68rem;
        font-weight: 700;
        padding: 0.25rem 0.45rem;
        border-radius: 6px;
    }

    .ins-today-info {
        min-width: 0;
        display: flex;
        flex-direction: column;
        gap: 0.15rem;
    }

    .ins-today-info strong {
        display: block;
        font-size: 0.78rem;
        font-weight: 700;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .ins-today-info small {
        font-size: 0.65rem;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .ins-today-empty {
        text-align: center;
        padding: 1.5rem 0.5rem;
        color: #94a3b8;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        flex: 1;
    }

    .ins-today-empty i {
        font-size: 1.5rem;
        margin-bottom: 0.4rem;
        display: block;
        color: #cbd5e1;
    }

    .ins-today-empty p {
        font-size: 0.75rem;
        margin: 0;
        font-weight: 500;
    }

    /* --- Peserta per Kelas (Carousel) --- */
    .ins-peserta-carousel-card {
        display: flex;
        flex-direction: column;
        justify-content: center;
        flex: none; /* Prevent stretching */
    }

    .ins-carousel-nav {
        display: flex;
        gap: 0.25rem;
    }

    .ins-carousel-btn {
        width: 24px;
        height: 24px;
        border-radius: 6px;
        border: 1px solid #e2e8f0;
        background: #f8fafc;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.6rem;
        cursor: pointer;
        transition: all 0.2s;
    }

    .ins-carousel-btn:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    .ins-carousel-wrapper {
        display: grid;
        overflow: hidden;
        align-items: center;
        width: 100%;
        min-height: 48px;
    }

    .ins-carousel-item {
        grid-area: 1 / 1;
        width: 100%;
        opacity: 0;
        pointer-events: none;
        transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1), opacity 0.5s ease;
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 0.5rem 0;
        transform: translateX(20px); /* default slight offset for elegant slide */
    }

    .ins-carousel-item.active {
        opacity: 1;
        pointer-events: auto;
        transform: translateX(0);
        z-index: 2;
    }
    
    .ins-carousel-item.slide-left-enter {
        transform: translateX(30px);
    }
    
    .ins-carousel-item.slide-left-exit {
        transform: translateX(-30px);
        opacity: 0;
    }

    .ins-carousel-item.slide-right-enter {
        transform: translateX(-30px);
    }

    .ins-carousel-item.slide-right-exit {
        transform: translateX(30px);
        opacity: 0;
    }

    .ins-peserta-info strong {
        display: block;
        font-size: 0.75rem;
        font-weight: 700;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        max-width: 150px;
    }

    .ins-peserta-info small {
        font-size: 0.65rem;
        color: #94a3b8;
    }

    .ins-peserta-count {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.1rem;
    }

    .ins-count-badge {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        background: linear-gradient(135deg, #dcfce7, #bbf7d0);
        color: #059669;
        font-size: 0.85rem;
        font-weight: 800;
    }

    .ins-peserta-count small {
        font-size: 0.55rem;
        color: #94a3b8;
        font-weight: 600;
        text-transform: uppercase;
    }

    /* ===================================
       KELAS YANG DIAMPU — Card Grid
       =================================== */
    .ins-classes-section {
        margin-bottom: 1.5rem;
    }

    .ins-class-count {
        font-size: 0.72rem;
        font-weight: 700;
        background: #ecfeff;
        color: #0e7490;
        padding: 0.3rem 0.8rem;
        border-radius: 8px;
    }

    .ins-classes-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
    }

    .ins-class-row {
        background: white;
        border: 1px solid #f1f5f9;
        border-radius: 16px;
        padding: 1rem 1.25rem;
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
        gap: 1rem;
        flex: 1;
        min-width: 0;
    }

    .ins-row-icon {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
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
        font-size: 0.8rem;
        color: #64748b;
        margin: 0;
        font-weight: 500;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .ins-row-kelas-badge {
        display: inline-block;
        background: #eef2ff;
        color: #4f46e5;
        padding: 0.15rem 0.5rem;
        border-radius: 6px;
        font-weight: 800;
        font-size: 0.7rem;
        margin-left: 0.35rem;
        border: 1px solid #c7d2fe;
        vertical-align: middle;
        transform: translateY(-1px);
    }

    .ins-row-center {
        flex: 1.5;
    }

    .ins-row-meta {
        display: flex;
        gap: 1.2rem;
        align-items: center;
    }

    .ins-row-meta span {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        font-size: 0.82rem;
        color: #475569;
        font-weight: 500;
        white-space: nowrap;
    }

    .ins-row-meta span i {
        color: #cbd5e1;
        font-size: 0.9rem;
    }

    .ins-meta-time { background: #f8fafc; padding: 0.4rem 0.75rem; border-radius: 8px; border: 1px solid #f1f5f9; }
    .ins-meta-time i { color: #059669 !important; }

    .ins-row-right {
        flex-shrink: 0;
    }

    .ins-btn-course {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        background: #10b981;
        color: white;
        padding: 0.65rem 1.25rem;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    }

    .ins-btn-course:hover {
        background: #059669;
        color: white;
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.3);
        transform: translateY(-1px);
    }

    .ins-btn-course i {
        font-size: 0.75rem;
        transition: transform 0.2s;
    }

    .ins-btn-course:hover i {
        transform: translateX(3px);
    }

    /* -------- EMPTY STATE -------- */
    .ins-empty-state {
        grid-column: 1 / -1;
        text-align: center;
        padding: 3.5rem 1.5rem;
        background: #f8fafc;
        border-radius: 16px;
        border: 2px dashed #e2e8f0;
    }

    .ins-empty-icon {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: linear-gradient(135deg, #dcfce7, #bbf7d0);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.75rem;
        color: #059669;
    }

    .ins-empty-state h4 {
        font-size: 1.05rem;
        font-weight: 700;
        color: #334155;
        margin: 0 0 0.3rem;
    }

    .ins-empty-state p {
        font-size: 0.85rem;
        color: #94a3b8;
        margin: 0;
    }

    /* ===================================
       RESPONSIVE
       =================================== */
    @media (max-width: 991px) {
        .ins-top-row {
            grid-template-columns: 1fr;
        }

        .ins-top-right {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .ins-calendar-card {
            grid-column: span 2;
        }

        .ins-banner {
            min-height: auto;
            padding: 1.5rem 1.5rem 0;
        }

        .ins-fun-fact-card {
            margin: 0 -1.5rem;
            padding: 0.75rem 1.5rem;
        }

        .ins-banner-top {
            align-items: center;
        }

        .ins-class-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .ins-row-center {
            width: 100%;
        }

        .ins-row-meta {
            flex-wrap: wrap;
        }

        .ins-row-right {
            width: 100%;
        }

        .ins-btn-course {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 768px) {
        .ins-top-right {
            grid-template-columns: 1fr;
        }

        .ins-calendar-card {
            grid-column: span 1;
        }

        .ins-actions-grid {
            grid-template-columns: 1fr;
        }

        .ins-today-list {
            max-height: none;
            overflow-y: visible;
        }
    }

    @media (max-width: 640px) {
        .ins-stats {
            grid-template-columns: 1fr 1fr;
        }

        .ins-banner-content h1 {
            font-size: 1.5rem;
        }

        .ins-row-meta {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const carousel = document.getElementById('ins-peserta-carousel');
        if (!carousel) return;

        const items = carousel.querySelectorAll('.ins-carousel-item');
        if (items.length <= 1) return; // No need to slide if 0 or 1 item

        const btnPrev = document.getElementById('ins-carousel-prev');
        const btnNext = document.getElementById('ins-carousel-next');
        
        let currentIndex = 0;
        let isAnimating = false;
        let autoSlideInterval;

        function slide(newIndex, direction) {
            if (isAnimating || newIndex === currentIndex) return;
            isAnimating = true;

            const currentItem = items[currentIndex];
            const nextItem = items[newIndex];

            // Setup exit/enter classes based on direction
            const exitClass = direction === 'next' ? 'slide-left-exit' : 'slide-right-exit';
            const enterClass = direction === 'next' ? 'slide-left-enter' : 'slide-right-enter';

            nextItem.classList.add(enterClass);
            
            // Force reflow
            void nextItem.offsetWidth;

            currentItem.classList.add(exitClass);
            currentItem.classList.remove('active');
            
            nextItem.classList.remove(enterClass);
            nextItem.classList.add('active');

            setTimeout(() => {
                currentItem.classList.remove(exitClass);
                currentIndex = newIndex;
                isAnimating = false;
            }, 500); // Matches CSS transition duration
        }

        function slideNext() {
            let nextIndex = (currentIndex + 1) % items.length;
            slide(nextIndex, 'next');
        }

        function slidePrev() {
            let prevIndex = (currentIndex - 1 + items.length) % items.length;
            slide(prevIndex, 'prev');
        }

        if (btnNext) btnNext.addEventListener('click', () => {
            slideNext();
            resetAutoSlide();
        });
        
        if (btnPrev) btnPrev.addEventListener('click', () => {
            slidePrev();
            resetAutoSlide();
        });

        function startAutoSlide() {
            autoSlideInterval = setInterval(slideNext, 4000); // Slide every 4 seconds
        }

        function resetAutoSlide() {
            clearInterval(autoSlideInterval);
            startAutoSlide();
        }

        // Pause on hover
        carousel.addEventListener('mouseenter', () => clearInterval(autoSlideInterval));
        carousel.addEventListener('mouseleave', startAutoSlide);

        startAutoSlide();
    });
</script>
@endpush
