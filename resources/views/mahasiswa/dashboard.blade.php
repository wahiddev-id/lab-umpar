@extends('layouts.mahasiswa')

@section('title', 'Dashboard')

@section('content')
@php
    $hour = (int) date('H');
    if ($hour >= 5 && $hour < 12) $sapaan = 'Selamat Pagi';
    elseif ($hour >= 12 && $hour < 15) $sapaan = 'Selamat Siang';
    elseif ($hour >= 15 && $hour < 18) $sapaan = 'Selamat Sore';
    else $sapaan = 'Selamat Malam';

    $emojiSapaan = ['Selamat Pagi' => '🌅', 'Selamat Siang' => '☀️', 'Selamat Sore' => '🌇', 'Selamat Malam' => '🌙'];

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
        'Baca modul praktikum sebelum masuk lab agar lebih siap! 📖',
        'Jangan lupa bawa kartu kontrol setiap pertemuan! 📋',
        'Datang 15 menit lebih awal untuk persiapan! ⏰',
        'Pastikan alat dan bahan sudah siap sebelum mulai praktikum! 🔬',
        'Catat setiap hasil pengamatan dengan teliti! ✍️',
        'Tanya instruktur jika ada yang kurang dipahami! 🙋',
    ];
    $tipHariIni = $tipsLab[array_rand($tipsLab)];
@endphp

<div class="eduwave-dashboard">
    
    {{-- ====== TOP ROW: Banner + Kalender ====== --}}
    @php
        // Hitung minggu saat ini (Senin s/d Minggu)
        $todayCarbon = \Carbon\Carbon::now();
        $senin = $todayCarbon->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
        $minggu = $senin->copy()->addDays(6);
        $hariMingguIni = [];
        for ($i = 0; $i < 7; $i++) {
            $d = $senin->copy()->addDays($i);
            $hariMingguIni[] = $d;
        }
        $hariSingkatMap = ['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'];
    @endphp

    <div class="top-row">
        {{-- Kolom Kiri: Ucapan + Stat Pills --}}
        <div class="top-left">
            {{-- Kartu Ucapan --}}
            <div class="greeting-banner">
                <div class="banner-top">
                    <div class="banner-content">
                        <div class="user-badge">
                            @if($is_peserta)
                                <i class="fas fa-flask"></i> Praktikan Aktif
                            @else
                                <i class="fas fa-user-clock"></i> Mahasiswa
                            @endif
                        </div>
                        <h1>{{ $sapaan }}, {{ explode(' ', Auth::user()->nama)[0] }}!</h1>
                    </div>
                    <div class="banner-avatar">
                        @if(Auth::user()->avatar && Storage::disk('public')->exists(Auth::user()->avatar))
                            <img src="{{ Storage::url(Auth::user()->avatar) }}" alt="Avatar" style="width: 80px; height: 80px; object-fit: cover; border-radius: 16px; border: 2px solid rgba(255,255,255,0.8); box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
                        @else
                            <div class="avatar-placeholder">
                                <i class="fas fa-user"></i>
                            </div>
                        @endif
                    </div>
                </div>
                <div class="fun-fact-card">
                    <div class="bulb-icon">💡</div>
                    <div class="fact-text">
                        <strong>Tips Hari Ini</strong>
                        <p>{{ $tipHariIni }}</p>
                    </div>
                </div>
            </div>

            {{-- Stat Pills --}}
            <div class="stat-pills">
                <div class="stat-pill pill-blue">
                    <i class="fas fa-file-signature"></i>
                    <span class="pill-val">{{ $total_pendaftaran }}</span>
                    <span class="pill-label">Pendaftaran</span>
                </div>
                <div class="stat-pill pill-green">
                    <i class="fas fa-check-circle"></i>
                    <span class="pill-val">{{ $pendaftaran_diterima }}</span>
                    <span class="pill-label">Diterima</span>
                </div>
                <div class="stat-pill pill-amber">
                    <i class="fas fa-calendar-check"></i>
                    <span class="pill-val">{{ $jadwal_saya->count() }}</span>
                    <span class="pill-label">Jadwal</span>
                </div>
                <div class="stat-pill pill-pink">
                    <i class="fas fa-award"></i>
                    <span class="pill-val">—</span>
                    <span class="pill-label">Sertifikat</span>
                </div>
            </div>

            {{-- Praktikum Saya --}}
            <div class="section-card" style="background: white; border-radius: 16px; padding: 1.5rem; border: 1px solid #f8fafc; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);">
                <div class="section-header" style="margin-top: 0;">
                    <h3>Praktikum Saya</h3>
                    <a href="{{ route('mahasiswa.jadwal.index') }}" class="btn-all-courses">
                        <i class="fas fa-th-large"></i> Lihat Semua
                    </a>
                </div>

                <div class="learning-list" style="margin-top: 1rem;">
                    @forelse($jadwal_saya as $j)
                        <div class="learning-item">
                            <div class="learning-icon" style="background: {{ ['#eff6ff','#ecfdf5','#fef3c7','#fce7f3','#f0fdf4'][$loop->index % 5] }}; color: {{ ['#2563eb','#059669','#d97706','#db2777','#16a34a'][$loop->index % 5] }};">
                                <i class="fas fa-flask"></i>
                            </div>
                            <div class="learning-info">
                                <h4>{{ $j->mata_kuliah }}</h4>
                                <p>{{ $j->praktikum->nama_praktikum ?? '-' }} • Kelas {{ $j->kelas->nama_kelas ?? '-' }}</p>
                                <div class="learning-meta">
                                    <span class="meta-tag"><i class="fas fa-clock"></i> {{ $j->hari ?? '-' }}, {{ $j->jam_mulai ?? '-' }}</span>
                                    <span class="meta-tag"><i class="fas fa-map-marker-alt"></i> {{ $j->ruangan->nama_ruangan ?? '-' }}</span>
                                </div>
                            </div>
                            <div class="learning-action">
                                <a href="{{ route('mahasiswa.jadwal.show', $j->id) }}" class="btn-continue">Detail <i class="fas fa-arrow-right"></i></a>
                            </div>
                        </div>
                    @empty
                        <div class="empty-learning">
                            <div class="empty-illustration">
                                <i class="fas fa-flask"></i>
                            </div>
                            <h4>Belum Ada Praktikum</h4>
                            <p>Jadwal praktikum akan muncul setelah pendaftaranmu disetujui.</p>
                            @if(!$is_peserta)
                                <a href="{{ route('mahasiswa.pendaftaran.create') }}" class="btn-register-now">
                                    <i class="fas fa-plus-circle"></i> Daftar Praktikum
                                </a>
                            @endif
                        </div>
                    @endforelse
                </div>
            </div>

            {{-- Instruktur Praktikum --}}
            <div class="section-card stretch-last" style="background: white; border-radius: 16px; padding: 1.5rem; border: 1px solid #f8fafc; box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);">
                <div class="section-header" style="margin-top: 0;">
                    <h3>Instruktur Praktikum</h3>
                </div>
                
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 1rem; margin-top: 1rem;">
                    @forelse($instruktur_praktikum as $inst)
                        <div style="background: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 12px; padding: 1rem; display: flex; align-items: center; gap: 1rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.1); transition: all 0.2s;">
                            @if($inst->avatar && Storage::disk('public')->exists($inst->avatar))
                                <img src="{{ Storage::url($inst->avatar) }}" style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover;" alt="Avatar {{ $inst->nama }}">
                            @else
                                <img src="https://ui-avatars.com/api/?name={{ urlencode($inst->nama) }}&background=15803d&color=fff" style="width: 48px; height: 48px; border-radius: 50%; object-fit: cover;" alt="Avatar {{ $inst->nama }}">
                            @endif
                            <div style="min-width: 0;">
                                <strong style="display: block; font-size: 0.85rem; color: #0f172a; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; margin-bottom: 0.2rem;">{{ $inst->nama }}</strong>
                                <span style="display: inline-block; font-size: 0.65rem; font-weight: 600; color: #2563eb; background: #eff6ff; padding: 0.15rem 0.4rem; border-radius: 4px;">Instruktur Utama</span>
                            </div>
                        </div>
                    @empty
                        <div style="grid-column: 1 / -1; padding: 2.5rem; text-align: center; background: #f8fafc; border-radius: 12px; border: 1px dashed #cbd5e1; color: #64748b;">
                            <i class="fas fa-users-slash" style="font-size: 1.5rem; color: #94a3b8; margin-bottom: 0.5rem; display: block;"></i>
                            Belum ada data instruktur untuk praktikum Anda.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Kalender + Jadwal Hari Ini --}}
        <div class="top-right">
            {{-- Kartu Kalender Mingguan --}}
            <div class="weekly-calendar-card">
                <div class="wcal-header">
                    <h4><i class="far fa-calendar-alt"></i> {{ $bulanMap[(int)date('n')] }} {{ date('Y') }}</h4>
                </div>
                <div class="wcal-days">
                    @foreach($hariMingguIni as $idx => $d)
                        <div class="wcal-day {{ $d->isToday() ? 'is-today' : '' }}">
                            <span class="wcal-label">{{ $hariSingkatMap[$idx] }}</span>
                            <span class="wcal-date">{{ $d->format('d') }}</span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Jadwal Hari Ini --}}
            @php
                $hariIni = $hariMap[date('l')] ?? date('l');
                $jadwalHariIni = $jadwal_saya->filter(function($j) use ($hariIni) {
                    return strtolower($j->hari) === strtolower($hariIni);
                });
            @endphp
            <div class="today-schedule-card">
                <div class="tsc-header">
                    <h4><i class="fas fa-clock"></i> Jadwal Hari Ini</h4>
                    <span class="tsc-day">{{ $hariIni }}</span>
                </div>
                @forelse($jadwalHariIni as $jh)
                    <div class="tsc-item">
                        <div class="tsc-time">
                            <span>{{ \Carbon\Carbon::parse($jh->jam_mulai)->format('H:i') }}</span>
                        </div>
                        <div class="tsc-info">
                            <strong>{{ $jh->mata_kuliah ?? '-' }}</strong>
                            <small><i class="fas fa-map-marker-alt"></i> {{ $jh->ruangan->nama_ruangan ?? '-' }}</small>
                        </div>
                    </div>
                @empty
                    <div class="tsc-empty">
                        <i class="fas fa-coffee"></i>
                        <p>Tidak ada jadwal hari ini</p>
                    </div>
                @endforelse
            </div>

            {{-- Statistik Kehadiran --}}
            <div class="today-schedule-card">
                <div class="tsc-header">
                    <h4><i class="fas fa-chart-bar"></i> Statistik Kehadiran</h4>
                </div>
                
                @forelse($statistik_kehadiran as $sk)
                    <div class="att-item" style="margin-top: 0.75rem;">
                        <div style="display: flex; justify-content: space-between; font-size: 0.75rem; font-weight: 600; margin-bottom: 0.3rem;">
                            <span style="color: #334155;">{{ $sk->nama_praktikum }}</span>
                            <span style="color: #2563eb;">{{ $sk->persentase }}%</span>
                        </div>
                        <div style="width: 100%; height: 8px; background: #f1f5f9; border-radius: 4px; overflow: hidden;">
                            @php
                                $color = $sk->persentase >= 75 ? '#10b981' : ($sk->persentase >= 50 ? '#f59e0b' : '#ef4444');
                            @endphp
                            <div style="width: {{ $sk->persentase }}%; height: 100%; background: {{ $color }}; border-radius: 4px; transition: width 0.5s ease;"></div>
                        </div>
                        <div style="font-size: 0.65rem; color: #94a3b8; text-align: right; margin-top: 0.2rem;">
                            {{ $sk->total_hadir }}/{{ $sk->total_sesi }} Pertemuan
                        </div>
                    </div>
                @empty
                    <div class="tsc-empty">
                        <i class="fas fa-clipboard-check"></i>
                        <p>Belum ada data kehadiran</p>
                    </div>
                @endforelse
            </div>

            {{-- Pendaftaran Terbaru --}}
            <div class="today-schedule-card">
                <div class="tsc-header">
                    <h4><i class="fas fa-clipboard-list"></i> Pendaftaran Terbaru</h4>
                    <a href="{{ route('mahasiswa.pendaftaran.index') }}" style="font-size: 0.7rem; color: #2563eb; font-weight: 700; text-decoration: none; background: #eff6ff; padding: 0.2rem 0.6rem; border-radius: 6px;">Riwayat</a>
                </div>

                @if($pendaftaran_terbaru->count() > 0)
                    <div class="tsc-list">
                        @foreach($pendaftaran_terbaru as $p)
                            <a href="{{ route('mahasiswa.pendaftaran.show', $p->id) }}" class="tsc-item" style="text-decoration: none; align-items: center; cursor: pointer;">
                                <div class="reg-icon" style="background: #eff6ff; color: #3b82f6; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; flex-shrink: 0;">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                                <div class="tsc-info" style="flex: 1;">
                                    <strong style="font-size: 0.78rem;">{{ $p->praktikum->nama_praktikum ?? 'Praktikum' }}</strong>
                                    <small style="font-size: 0.65rem;">Kls {{ $p->kelas->nama_kelas ?? '-' }} • {{ $p->periode->nama_periode ?? '-' }}</small>
                                </div>
                                @php
                                    $badges = [
                                        'diterima' => ['bg' => '#ecfdf5', 'color' => '#059669', 'icon' => 'check-circle', 'text' => 'Diterima'],
                                        'menunggu' => ['bg' => '#fffbeb', 'color' => '#d97706', 'icon' => 'clock', 'text' => 'Menunggu'],
                                        'ditolak'  => ['bg' => '#fef2f2', 'color' => '#ef4444', 'icon' => 'times-circle', 'text' => 'Ditolak'],
                                    ];
                                    $b = $badges[$p->status] ?? ['bg' => '#f1f5f9', 'color' => '#64748b', 'icon' => 'info-circle', 'text' => ucfirst($p->status)];
                                @endphp
                                <span class="tsc-day" style="background: {{ $b['bg'] }}; color: {{ $b['color'] }}; font-size: 0.65rem; padding: 0.25rem 0.5rem; display: flex; align-items: center; gap: 0.25rem; white-space: nowrap;">
                                    <i class="fas fa-{{ $b['icon'] }}"></i> {{ $b['text'] }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="tsc-empty">
                        <i class="fas fa-info-circle"></i>
                        <p>Belum ada pendaftaran.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

</div>

@endsection

@push('styles')
<style>
    /* ===================================
       EDUWAVE-STYLE DASHBOARD — INDO
       =================================== */
    .eduwave-dashboard {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: #1e293b;
        max-width: 1200px;
        margin: 0 auto;
    }

    /* -------- TOP ROW -------- */
    .top-row {
        display: grid;
        grid-template-columns: 1fr 280px;
        gap: 1.25rem;
        /* align-items: stretch by default agar tinggi kedua kolom selalu sama! */
        margin-bottom: 1.5rem;
    }

    .top-left {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        height: 100%;
    }

    /* -------- GREETING BANNER -------- */
    .greeting-banner {
        background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
        border-radius: 24px;
        padding: 2rem 2rem 0;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
        border: 1px solid #2563eb;
        min-height: 200px;
    }

    .greeting-banner::before {
        content: '';
        position: absolute;
        top: -100px;
        right: -50px;
        width: 300px;
        height: 300px;
        background: radial-gradient(circle, rgba(59,130,246,0.1) 0%, transparent 70%);
        border-radius: 50%;
    }

    .banner-top {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        z-index: 2;
        margin-bottom: 1.25rem;
    }

    .banner-content {
        flex: 1;
        min-width: 0;
    }

    .user-badge {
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

    .banner-content h1 {
        font-size: 2rem;
        font-weight: 800;
        color: #ffffff;
        margin: 0;
        line-height: 1.3;
    }

    /* Avatar Photo Placeholder */
    .banner-avatar {
        flex-shrink: 0;
        margin-left: 1.5rem;
    }

    .avatar-placeholder {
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

    .avatar-placeholder:hover {
        border-color: #94a3b8;
        color: #64748b;
    }

    /* Tips Card — full-width bottom strip */
    .fun-fact-card {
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

    .bulb-icon {
        font-size: 1.3rem;
        flex-shrink: 0;
        line-height: 1;
    }

    .fact-text strong {
        display: block;
        font-size: 0.72rem;
        color: #64748b;
        margin-bottom: 0.15rem;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .fact-text p {
        font-size: 0.85rem;
        font-weight: 600;
        color: #334155;
        margin: 0;
        line-height: 1.4;
    }

    /* -------- WEEKLY CALENDAR CARD -------- */
    .weekly-calendar-card {
        background: white;
        border: 1px solid #f8fafc; /* border-slate-50 */
        border-radius: 20px;
        padding: 1rem 0.75rem;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04); /* Soft shadow */
        display: flex;
        flex-direction: column;
        justify-content: center;
        overflow: hidden;
        box-sizing: border-box;
    }

    .wcal-header {
        margin-bottom: 0.75rem;
        padding: 0 0.25rem;
    }

    .wcal-header h4 {
        font-size: 0.9rem;
        font-weight: 700;
        margin: 0;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .wcal-header h4 i {
        color: #3b82f6;
    }

    .wcal-days {
        display: grid;
        grid-template-columns: repeat(7, 1fr);
        gap: 0;
    }

    .wcal-day {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.3rem;
        padding: 0.35rem 0;
        border-radius: 10px;
        transition: all 0.2s;
        cursor: default;
    }

    .wcal-label {
        font-size: 0.65rem;
        font-weight: 700;
        color: #94a3b8;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }

    .wcal-date {
        width: 30px;
        height: 30px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
        color: #334155;
        transition: all 0.2s;
    }

    .wcal-day.is-today .wcal-label {
        color: #2563eb;
    }

    .wcal-day.is-today .wcal-date {
        background: linear-gradient(135deg, #2563eb, #3b82f6);
        color: white;
        font-weight: 700;
        box-shadow: 0 3px 10px rgba(37, 99, 235, 0.35);
    }

    .wcal-day:not(.is-today):hover {
        background: #f8fafc;
    }

    .wcal-day:not(.is-today):hover .wcal-date {
        background: #f1f5f9;
    }

    /* -------- TODAY SCHEDULE CARD -------- */
    .top-right {
        display: flex;
        flex-direction: column;
        gap: 1.25rem; /* Samakan dengan gap layout `.top-row` */
        height: 100%; /* Agar mengikuti tinggi kolom sebelahnya */
    }

    .today-schedule-card {
        background: white;
        border: 1px solid #f8fafc; /* border-slate-50 */
        border-radius: 16px;
        padding: 1.5rem 1.25rem;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04); /* Soft shadow */
        min-height: auto; /* Hilangkan min-height statis */
        display: flex;
        flex-direction: column;
        flex: 1; /* Menjadikan SEMUA 3 kartu kanan sama tinggi saat berbagi ruang kosong */
    }

    /* Agar card paling bawah di sisi kiri meregang */
    .section-card.stretch-last {
        flex: 1; 
        display: flex;
        flex-direction: column;
    }

    .tsc-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.75rem;
    }

    .tsc-header h4 {
        font-size: 0.85rem;
        font-weight: 700;
        margin: 0;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }

    .tsc-header h4 i {
        color: #3b82f6;
    }

    .tsc-day {
        font-size: 0.7rem;
        font-weight: 700;
        background: #eff6ff;
        color: #2563eb;
        padding: 0.2rem 0.6rem;
        border-radius: 6px;
    }

    .tsc-item {
        display: flex;
        align-items: flex-start;
        gap: 0.65rem;
        padding: 0.6rem 0;
        border-bottom: 1px solid #f8fafc;
    }

    .tsc-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }

    .tsc-time {
        flex-shrink: 0;
    }

    .tsc-time span {
        display: inline-block;
        background: #f1f5f9;
        color: #334155;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 0.25rem 0.5rem;
        border-radius: 6px;
    }

    .tsc-info {
        min-width: 0;
    }

    .tsc-info strong {
        display: block;
        font-size: 0.8rem;
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 0.15rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .tsc-info small {
        font-size: 0.68rem;
        color: #94a3b8;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .tsc-empty {
        text-align: center;
        padding: 1rem 0.5rem;
        color: #94a3b8;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        flex: 1; /* Mengisi sisa ruang jika parent meregang */
    }

    .tsc-empty i {
        font-size: 1.3rem;
        margin-bottom: 0.3rem;
        display: block;
    }

    .tsc-empty p {
        font-size: 0.78rem;
        margin: 0;
        font-weight: 500;
    }

    /* -------- STAT PILLS -------- */
    .stat-pills {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 0.75rem;
    }

    .stat-pill {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.6rem 0.85rem;
        border-radius: 12px;
        font-size: 0.82rem;
        font-weight: 600;
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        border: 1px solid transparent;
    }

    .stat-pill:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.08);
    }

    .stat-pill i { font-size: 1rem; }
    .pill-val { font-weight: 800; font-size: 1.1rem; }
    .pill-label { color: inherit; opacity: 0.75; font-weight: 500; }

    .pill-blue { background: #3b82f6; color: #ffffff; border-color: #2563eb; }
    .pill-green { background: #10b981; color: #ffffff; border-color: #059669; }
    .pill-amber { background: #f59e0b; color: #ffffff; border-color: #d97706; }
    .pill-pink { background: #ec4899; color: #ffffff; border-color: #db2777; }

    /* -------- DASHBOARD GRID -------- */
    .dashboard-grid {
        display: block;
    }

    /* -------- SECTION HEADER -------- */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .section-header h3 {
        font-size: 1.2rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
    }

    .btn-all-courses {
        background: #eff6ff;
        color: #2563eb;
        padding: 0.5rem 1rem;
        border-radius: 10px;
        text-decoration: none;
        font-size: 0.82rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: all 0.2s;
        border: 1px solid #dbeafe;
    }

    .btn-all-courses:hover {
        background: #dbeafe;
        transform: translateY(-1px);
    }

    /* -------- LEARNING LIST -------- */
    .learning-list {
        display: flex;
        flex-direction: column;
        gap: 0;
    }

    .learning-item {
        padding: 1.15rem 0;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: all 0.2s;
    }

    .learning-item:last-child { border-bottom: none; }

    .learning-item:hover {
        background: #fafbfc;
        margin: 0 -1rem;
        padding-left: 1rem;
        padding-right: 1rem;
        border-radius: 12px;
    }

    .learning-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .learning-info {
        flex: 1;
        min-width: 0;
    }

    .learning-info h4 {
        font-size: 0.95rem;
        font-weight: 700;
        margin: 0 0 0.2rem;
        color: #0f172a;
    }

    .learning-info p {
        font-size: 0.82rem;
        color: #64748b;
        margin: 0 0 0.4rem;
    }

    .learning-meta {
        display: flex;
        gap: 0.75rem;
        flex-wrap: wrap;
    }

    .meta-tag {
        font-size: 0.72rem;
        color: #94a3b8;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }

    .btn-continue, .btn-start {
        text-decoration: none;
        font-size: 0.82rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        white-space: nowrap;
    }

    .btn-continue {
        color: #2563eb;
        padding: 0.4rem 0.85rem;
        border-radius: 8px;
        transition: all 0.2s;
    }

    .btn-continue:hover {
        background: #eff6ff;
    }

    /* -------- EMPTY STATE -------- */
    .empty-learning {
        text-align: center;
        padding: 3rem 1.5rem;
        background: #fafbfc;
        border-radius: 16px;
        border: 2px dashed #e2e8f0;
    }

    .empty-illustration {
        width: 70px;
        height: 70px;
        border-radius: 50%;
        background: linear-gradient(135deg, #eff6ff, #dbeafe);
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1rem;
        font-size: 1.75rem;
        color: #3b82f6;
    }

    .empty-learning h4 {
        font-size: 1.05rem;
        font-weight: 700;
        color: #334155;
        margin: 0 0 0.3rem;
    }

    .empty-learning p {
        font-size: 0.85rem;
        color: #94a3b8;
        margin: 0 0 1.25rem;
    }

    .btn-register-now {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.65rem 1.5rem;
        background: linear-gradient(135deg, #2563eb, #3b82f6);
        color: white;
        border-radius: 12px;
        font-size: 0.85rem;
        font-weight: 700;
        text-decoration: none;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        transition: all 0.3s;
    }

    .btn-register-now:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(37, 99, 235, 0.4);
    }

    /* -------- REGISTRATION LIST -------- */
    .registration-list {
        display: flex;
        flex-direction: column;
        background: white;
        border-radius: 16px;
        border: 1px solid #f1f5f9;
        overflow: hidden;
    }

    .registration-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 1.25rem;
        text-decoration: none;
        color: inherit;
        transition: all 0.2s;
        border-bottom: 1px solid #f8fafc;
    }

    .registration-item:last-child { border-bottom: none; }
    .registration-item:hover { background: #f8fafc; }

    .reg-left {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        min-width: 0;
    }

    .reg-icon {
        width: 38px;
        height: 38px;
        border-radius: 10px;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-size: 0.85rem;
        flex-shrink: 0;
    }

    .reg-info strong {
        display: block;
        font-size: 0.88rem;
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 0.1rem;
    }

    .reg-info small {
        font-size: 0.73rem;
        color: #94a3b8;
    }

    .reg-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.3rem 0.75rem;
        border-radius: 50px;
        font-size: 0.72rem;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .empty-registration {
        padding: 1.25rem;
        text-align: center;
    }

    .empty-registration p {
        font-size: 0.85rem;
        color: #94a3b8;
        margin: 0;
    }

    /* -------- LEADERBOARD -------- */
    .leaderboard-section {
        margin-top: 2.5rem;
        background: #f8fafc;
        border-radius: 20px;
        padding: 1.5rem;
        border: 1px solid #f1f5f9;
    }

    .leaderboard-section h3 {
        font-size: 1rem;
        font-weight: 700;
        margin: 0 0 1rem;
    }

    .avatars-row {
        display: flex;
        align-items: center;
    }

    .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        border: 3px solid white;
        margin-left: -10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.08);
        transition: transform 0.2s;
    }

    .avatar-circle:first-child { margin-left: 0; }
    .avatar-circle:hover { transform: scale(1.15); z-index: 2; }

    .more-users {
        margin-left: 12px;
        font-size: 0.82rem;
        font-weight: 700;
        color: #64748b;
        background: #e2e8f0;
        padding: 0.35rem 0.75rem;
        border-radius: 50px;
    }

    /* -------- SIDE WIDGETS -------- */
    .side-widgets {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .widget-card {
        background: white;
        border: 1px solid #f1f5f9;
        border-radius: 20px;
        padding: 1.25rem;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.03);
    }

    .widget-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .widget-header h4 {
        font-size: 0.95rem;
        font-weight: 700;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .widget-header h4 i {
        color: #3b82f6;
    }

    /* (old mini calendar removed, using weekly calendar in top row) */

    /* -------- MISSIONS / AKSI CEPAT -------- */
    .mission-list {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    .mission-list li {
        margin-bottom: 0.4rem;
    }

    .mission-list li:last-child { margin-bottom: 0; }

    .mission-list li a {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.7rem 0.75rem;
        border-radius: 12px;
        text-decoration: none;
        font-size: 0.85rem;
        font-weight: 600;
        color: #1e293b;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .mission-list li a:hover {
        background: #f8fafc;
        transform: translateX(4px);
    }

    .mission-list li a span {
        flex: 1;
    }

    .mission-icon {
        width: 32px;
        height: 32px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        flex-shrink: 0;
    }

    .mission-blue { background: #dbeafe; color: #2563eb; }
    .mission-teal { background: #ccfbf1; color: #0d9488; }
    .mission-green { background: #d1fae5; color: #059669; }
    .mission-gold { background: #fef3c7; color: #d97706; }
    .mission-purple { background: #ede9fe; color: #7c3aed; }

    .mission-arrow {
        font-size: 0.65rem;
        color: #cbd5e1;
        transition: color 0.2s;
    }

    .mission-list li a:hover .mission-arrow {
        color: #3b82f6;
    }

    /* -------- PROMO WIDGET -------- */
    .promo-widget {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%) !important;
        border: 1px solid #bfdbfe !important;
        position: relative;
        overflow: hidden;
    }

    .promo-widget::before {
        content: '';
        position: absolute;
        top: -30px;
        right: -30px;
        width: 100px;
        height: 100px;
        background: rgba(59, 130, 246, 0.08);
        border-radius: 50%;
    }

    .promo-widget h5 {
        font-size: 0.9rem;
        font-weight: 800;
        color: #1e40af;
        margin: 0 0 0.75rem;
    }

    .promo-content {
        display: flex;
        align-items: flex-end;
        gap: 1rem;
    }

    .promo-text {
        flex: 1;
    }

    .promo-text p {
        font-size: 0.85rem;
        font-weight: 600;
        color: #1e40af;
        line-height: 1.5;
        margin: 0;
    }

    .mascot-icon {
        font-size: 2.5rem;
        flex-shrink: 0;
        animation: orbit-float 3s ease-in-out infinite;
    }

    /* -------- RESPONSIVE -------- */
    @media (max-width: 991px) {
        .top-row {
            grid-template-columns: 1fr;
        }

        .weekly-calendar-card {
            align-self: auto;
        }

        .dashboard-grid {
            grid-template-columns: 1fr;
        }

        .greeting-banner {
            padding: 1.5rem 1.5rem 0;
        }

        .fun-fact-card {
            margin: 0 -1.5rem;
            padding: 0.75rem 1.5rem;
        }

        .avatar-placeholder {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            font-size: 1.5rem;
        }

        .side-widgets {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .promo-widget {
            grid-column: span 2;
        }
    }

    @media (max-width: 640px) {
        .stat-pills {
            display: grid;
            grid-template-columns: 1fr 1fr;
        }

        .banner-content h1 {
            font-size: 1.5rem;
        }

        .banner-character {
            display: none;
        }

        .learning-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.75rem;
        }

        .learning-action {
            align-self: flex-end;
        }

        .side-widgets {
            grid-template-columns: 1fr;
        }

        .promo-widget {
            grid-column: span 1;
        }

        .registration-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 0.5rem;
        }
    }
</style>
@endpush
