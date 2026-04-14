@extends('layouts.instruktur')

@section('title', 'Modul')

@section('content')
<div class="ins-dashboard">

    {{-- Header Halaman --}}
    <div class="ins-page-header">
        <i class="fas fa-book-open ins-header-watermark"></i>
        <div class="ins-header-content">
            <h2 class="ins-header-title">
                <i class="fas fa-book-open"></i>
                Manajemen Modul
            </h2>
            <p class="ins-header-subtitle">Upload dan kelola modul praktikum untuk setiap kelas yang Anda ampu.</p>
        </div>
    </div>

    {{-- Ringkasan Statistik Modul --}}
    <div class="ins-modul-stats">
        @php
            $totalModul = 0;
            foreach($jadwal as $j) {
                $totalModul += $j->modul_count ?? 0;
            }
        @endphp
        <div class="ins-mini-stat">
            <div class="ins-mini-stat-icon" style="background: linear-gradient(135deg, #10b981, #22c55e); color: #fff;">
                <i class="fas fa-chalkboard"></i>
            </div>
            <div class="ins-mini-stat-info">
                <span class="ins-mini-stat-val">{{ $jadwal->count() }}</span>
                <span class="ins-mini-stat-label">Kelas Aktif</span>
            </div>
        </div>
        <div class="ins-mini-stat">
            <div class="ins-mini-stat-icon" style="background: linear-gradient(135deg, #2563eb, #3b82f6); color: #fff;">
                <i class="fas fa-file-alt"></i>
            </div>
            <div class="ins-mini-stat-info">
                <span class="ins-mini-stat-val">{{ $totalModul }}</span>
                <span class="ins-mini-stat-label">Total Modul</span>
            </div>
        </div>
        <div class="ins-mini-stat">
            <div class="ins-mini-stat-icon" style="background: linear-gradient(135deg, #7c3aed, #8b5cf6); color: #fff;">
                <i class="fas fa-flask"></i>
            </div>
            <div class="ins-mini-stat-info">
                <span class="ins-mini-stat-val">{{ $praktikumList->count() }}</span>
                <span class="ins-mini-stat-label">Praktikum</span>
            </div>
        </div>
    </div>

    {{-- Bagian Filter --}}
    <div class="ins-filter-section">
        <form action="{{ route('instruktur.modul.index') }}" method="GET" class="ins-filter-form">
            <div class="ins-filter-grid">
                <div class="ins-filter-group">
                    <label for="kelas_id" class="ins-filter-label">
                        <i class="fas fa-filter"></i> Filter Kelas
                    </label>
                    <div class="ins-select-wrapper">
                        <select name="kelas_id" id="kelas_id" class="ins-select" onchange="this.form.submit()">
                            <option value="">Semua Kelas</option>
                            @foreach($kelasList as $k)
                                <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                    {{ $k->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down ins-select-arrow"></i>
                    </div>
                </div>
                <div class="ins-filter-group">
                    <label for="praktikum_id" class="ins-filter-label">
                        <i class="fas fa-flask"></i> Filter Praktikum
                    </label>
                    <div class="ins-select-wrapper">
                        <select name="praktikum_id" id="praktikum_id" class="ins-select" onchange="this.form.submit()">
                            <option value="">Semua Praktikum</option>
                            @foreach($praktikumList as $p)
                                <option value="{{ $p->id }}" {{ request('praktikum_id') == $p->id ? 'selected' : '' }}>
                                    Praktikum {{ $p->praktikum_ke }} - {{ $p->nama_praktikum }}
                                </option>
                            @endforeach
                        </select>
                        <i class="fas fa-chevron-down ins-select-arrow"></i>
                    </div>
                </div>
            </div>
            @if(request('kelas_id') || request('praktikum_id'))
            <div class="ins-filter-actions">
                <a href="{{ route('instruktur.modul.index') }}" class="ins-btn-reset">
                    <i class="fas fa-times"></i> Reset Filter
                </a>
            </div>
            @endif
        </form>
    </div>

    {{-- Daftar Jadwal / Kelas Modul --}}
    <div class="ins-classes-section">
        <div class="ins-section-title">
            <h3><i class="fas fa-folder-open"></i> Daftar Kelas Praktikum</h3>
            <span class="ins-class-count">{{ $jadwal->count() }} Kelas</span>
        </div>

        @if($jadwal->count() > 0)
        <div class="ins-classes-list">
            @foreach($jadwal as $j)
            <div class="ins-class-row">
                <div class="ins-row-left">
                    <div class="ins-row-icon" style="background: {{ ['#ecfdf5','#e0f2fe','#ede9fe','#fffbeb','#fef2f2'][$loop->index % 5] }}; color: {{ ['#059669','#0284c7','#7c3aed','#d97706','#ef4444'][$loop->index % 5] }};">
                        <i class="fas fa-flask"></i>
                    </div>
                    <div class="ins-row-info">
                        <h4>{{ $j->mata_kuliah ?? '-' }}</h4>
                        <p>
                            {{ $j->praktikum->nama_praktikum ?? '-' }}
                            <span class="ins-row-kelas-badge">Kelas {{ $j->kelas->nama_kelas ?? '-' }}</span>
                        </p>
                    </div>
                </div>

                <div class="ins-row-center">
                    <div class="ins-row-meta">
                        <span class="ins-meta-time"><i class="fas fa-clock"></i> {{ $j->hari }}, {{ $j->jam_mulai }} - {{ $j->jam_selesai }}</span>
                        <span class="ins-meta-room"><i class="fas fa-door-open"></i> {{ $j->ruangan->nama_ruangan ?? '-' }}</span>
                    </div>
                </div>

                <div class="ins-row-right">
                    <div class="ins-modul-count-badge {{ ($j->modul_count ?? 0) == 0 ? 'ins-badge-empty' : '' }}">
                        <span class="ins-count-number">{{ $j->modul_count ?? 0 }}</span>
                        <span class="ins-count-text">Modul</span>
                    </div>
                    <a href="{{ route('instruktur.modul.show', $j) }}" class="ins-btn-action">
                        <i class="fas fa-folder-open"></i> Kelola Modul
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="ins-empty-state">
            <div class="ins-empty-icon">
                <i class="fas fa-book"></i>
            </div>
            <h4>Belum Ada Jadwal</h4>
            <p>Anda belum memiliki jadwal praktikum yang aktif, atau tidak ada yang cocok dengan filter yang Anda pasang.</p>
        </div>
        @endif
    </div>

</div>
@endsection

@push('styles')
<style>
    /* ===================================================
       INSTRUKTUR MODUL INDEX — EMERALD GREEN NAVY-TEAL
       Konsisten dengan halaman Absensi & Nilai
       =================================================== */

    .ins-dashboard {
        font-family: 'Plus Jakarta Sans', sans-serif;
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
        margin-bottom: 1.5rem;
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

    .ins-page-header::after {
        content: '';
        position: absolute;
        top: 0; right: 0; bottom: 0; left: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.12) 1.5px, transparent 1.5px);
        background-size: 20px 20px;
        z-index: 1;
        pointer-events: none;
    }

    .ins-header-watermark {
        position: absolute;
        right: 5%;
        bottom: -20%;
        font-size: 14rem;
        color: rgba(255, 255, 255, 0.08);
        transform: rotate(15deg);
        z-index: 1;
        pointer-events: none;
    }

    .ins-header-content {
        position: relative;
        z-index: 2;
    }

    .ins-header-title {
        font-size: 1.6rem;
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
        font-size: 1.35rem;
        backdrop-filter: blur(4px);
    }

    .ins-header-subtitle {
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.95rem;
        margin: 0;
        font-weight: 500;
    }

    /* -------- STATISTIK MODUL -------- */
    .ins-modul-stats {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
    }

    .ins-mini-stat {
        background: white;
        border-radius: 14px;
        padding: 1rem 1.25rem;
        display: flex;
        align-items: center;
        gap: 0.85rem;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .ins-mini-stat:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    }

    .ins-mini-stat-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .ins-mini-stat-info {
        display: flex;
        flex-direction: column;
    }

    .ins-mini-stat-val {
        font-size: 1.35rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }

    .ins-mini-stat-label {
        font-size: 0.72rem;
        font-weight: 600;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: 0.02em;
    }

    /* -------- BAGIAN FILTER -------- */
    .ins-filter-section {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        margin-bottom: 1.5rem;
    }

    .ins-filter-form {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .ins-filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.25rem;
    }

    .ins-filter-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .ins-filter-label {
        font-size: 0.85rem;
        font-weight: 700;
        color: #475569;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .ins-filter-label i {
        color: #10b981;
    }

    .ins-select-wrapper {
        position: relative;
    }

    .ins-select {
        width: 100%;
        padding: 0.75rem 1rem;
        padding-right: 2.5rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 0.9rem;
        color: #334155;
        background: #f8fafc;
        appearance: none;
        transition: all 0.2s;
        font-family: inherit;
        font-weight: 500;
    }

    .ins-select:focus {
        outline: none;
        border-color: #10b981;
        background: #ffffff;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    .ins-select-arrow {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        pointer-events: none;
        font-size: 0.75rem;
    }

    .ins-filter-actions {
        display: flex;
        justify-content: flex-end;
        padding-top: 0.5rem;
        border-top: 1px dashed #e2e8f0;
    }

    .ins-btn-reset {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: #f1f5f9;
        color: #64748b;
        padding: 0.6rem 1.25rem;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.2s;
        border: 1px solid #e2e8f0;
    }

    .ins-btn-reset:hover {
        background: #e2e8f0;
        color: #0f172a;
        border-color: #cbd5e1;
    }

    /* -------- DAFTAR KELAS -------- */
    .ins-classes-section {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        border: 1px solid #f1f5f9;
        overflow: hidden;
    }

    .ins-section-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        background: #ffffff;
    }

    .ins-section-title h3 {
        font-size: 1.1rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.6rem;
    }

    .ins-section-title h3 i {
        color: #059669;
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
    }

    .ins-class-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        gap: 1.5rem;
    }

    .ins-class-row:last-child {
        border-bottom: none;
    }

    .ins-class-row:hover {
        background: #f8fafc;
    }

    .ins-row-left {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        flex: 1.5;
        min-width: 0;
    }

    .ins-row-icon {
        width: 52px;
        height: 52px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
        transition: transform 0.3s ease;
    }

    .ins-class-row:hover .ins-row-icon {
        transform: scale(1.05);
    }

    .ins-row-info {
        min-width: 0;
    }

    .ins-row-info h4 {
        margin: 0 0 0.25rem 0;
        font-size: 1.05rem;
        font-weight: 700;
        color: #0f172a;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .ins-row-info p {
        margin: 0;
        font-size: 0.8rem;
        color: #64748b;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .ins-row-kelas-badge {
        display: inline-block;
        background: #f59e0b;
        color: #ffffff;
        padding: 0.15rem 0.5rem;
        border-radius: 5px;
        font-weight: 800;
        font-size: 0.7rem;
        box-shadow: 0 2px 6px rgba(245, 158, 11, 0.3);
        letter-spacing: 0.5px;
    }

    .ins-row-center {
        flex: 1;
        display: flex;
        align-items: center;
    }

    .ins-row-meta {
        display: flex;
        flex-direction: column;
        gap: 0.4rem;
    }

    .ins-meta-time,
    .ins-meta-room {
        font-size: 0.8rem;
        color: #475569;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 500;
    }

    .ins-meta-time i,
    .ins-meta-room i {
        color: #94a3b8;
        width: 14px;
        text-align: center;
    }

    .ins-meta-time,
    .ins-meta-room {
        background: #f8fafc;
        padding: 0.35rem 0.75rem;
        border-radius: 8px;
        border: 1px solid #f1f5f9;
        display: inline-flex;
        width: max-content;
    }

    .ins-meta-time i,
    .ins-meta-room i {
        color: #10b981 !important;
    }

    .ins-row-right {
        display: flex;
        align-items: center;
        gap: 1rem;
        flex-shrink: 0;
    }

    /* -------- BADGE JUMLAH MODUL -------- */
    .ins-modul-count-badge {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.15rem;
        padding: 0.5rem 0.85rem;
        background: linear-gradient(135deg, #d1fae5, #a7f3d0);
        border-radius: 12px;
        border: 1px solid #6ee7b7;
        min-width: 60px;
        transition: all 0.3s;
    }

    .ins-class-row:hover .ins-modul-count-badge {
        background: linear-gradient(135deg, #a7f3d0, #6ee7b7);
        border-color: #34d399;
    }
    
    .ins-modul-count-badge.ins-badge-empty {
        background: linear-gradient(135deg, #e2e8f0, #cbd5e1);
        border-color: #94a3b8;
    }

    .ins-class-row:hover .ins-modul-count-badge.ins-badge-empty {
        background: linear-gradient(135deg, #cbd5e1, #94a3b8);
        border-color: #64748b;
    }

    .ins-badge-empty .ins-count-number {
        color: #475569;
    }

    .ins-badge-empty .ins-count-text {
        color: #64748b;
    }

    .ins-count-number {
        font-size: 1.3rem;
        font-weight: 800;
        color: #047857;
        line-height: 1;
    }

    .ins-count-text {
        font-size: 0.6rem;
        font-weight: 800;
        color: #059669;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* -------- TOMBOL AKSI -------- */
    .ins-btn-action {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 0.7rem 1.25rem;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
        white-space: nowrap;
    }

    .ins-btn-action:hover {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.3);
        transform: translateY(-2px);
        color: white;
    }

    /* -------- KEADAAN KOSONG -------- */
    .ins-empty-state {
        text-align: center;
        padding: 4rem 2rem;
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
        animation: emptyPulse 3s ease-in-out infinite;
    }

    @keyframes emptyPulse {
        0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(16, 185, 129, 0.2); }
        50% { transform: scale(1.05); box-shadow: 0 0 0 15px rgba(16, 185, 129, 0); }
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
        margin: 0 auto;
        max-width: 400px;
        line-height: 1.5;
    }

    /* -------- ANIMASI MASUK -------- */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(16px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    .ins-page-header   { animation: fadeInUp 0.5s ease-out; }
    .ins-modul-stats   { animation: fadeInUp 0.5s ease-out 0.05s both; }
    .ins-filter-section { animation: fadeInUp 0.5s ease-out 0.1s both; }
    .ins-classes-section { animation: fadeInUp 0.5s ease-out 0.15s both; }

    .ins-class-row {
        animation: fadeInUp 0.4s ease-out both;
    }

    .ins-class-row:nth-child(1) { animation-delay: 0.2s; }
    .ins-class-row:nth-child(2) { animation-delay: 0.25s; }
    .ins-class-row:nth-child(3) { animation-delay: 0.3s; }
    .ins-class-row:nth-child(4) { animation-delay: 0.35s; }
    .ins-class-row:nth-child(5) { animation-delay: 0.4s; }

    /* -------- DESAIN RESPONSIF -------- */
    @media (max-width: 1024px) {
        .ins-class-row {
            flex-direction: column;
            align-items: flex-start;
        }

        .ins-row-left, .ins-row-center, .ins-row-right {
            width: 100%;
        }

        .ins-row-center {
            padding-left: 4.75rem;
            margin-top: -0.25rem;
            margin-bottom: 0.5rem;
        }

        .ins-row-meta {
            flex-direction: row;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .ins-row-right {
            justify-content: flex-start;
            padding-left: 4.75rem;
        }
    }

    @media (max-width: 768px) {
        .ins-page-header {
            padding: 1.5rem;
            border-radius: 16px;
        }

        .ins-header-title {
            font-size: 1.3rem;
        }

        .ins-header-watermark {
            font-size: 8rem;
        }

        .ins-modul-stats {
            grid-template-columns: 1fr;
            gap: 0.75rem;
        }

        .ins-filter-grid {
            grid-template-columns: 1fr;
        }

        .ins-section-title {
            flex-direction: column;
            justify-content: center;
            gap: 0.6rem;
            text-align: center;
        }

        .ins-section-title h3 {
            justify-content: center;
        }

        .ins-row-center {
            padding-left: 0;
            margin-top: 0;
        }

        .ins-row-meta {
            flex-direction: column;
            gap: 0.5rem;
        }

        .ins-row-right {
            padding-left: 0;
            flex-direction: row;
            width: 100%;
            justify-content: space-between;
        }

        .ins-btn-action {
            flex: 1;
            justify-content: center;
        }
    }

    @media (max-width: 480px) {
        .ins-page-header {
            padding: 1.25rem;
        }

        .ins-header-title {
            font-size: 1.15rem;
            gap: 0.5rem;
        }

        .ins-header-title i {
            padding: 0.4rem;
            font-size: 1.1rem;
        }

        .ins-header-subtitle {
            font-size: 0.8rem;
        }

        .ins-row-right {
            flex-direction: column;
            align-items: stretch;
        }

        .ins-modul-count-badge {
            flex-direction: row;
            gap: 0.5rem;
            justify-content: center;
        }
    }
</style>
@endpush
