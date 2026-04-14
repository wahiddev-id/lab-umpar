@extends('layouts.instruktur')

@section('title', 'Manajemen Absensi')

@section('content')
<div class="ins-dashboard">
    {{-- Header Halaman / Banner --}}
    <div class="ins-page-header">
        <div class="ins-header-content">
            <h2 class="ins-header-title">
                <i class="fas fa-clipboard-check"></i>
                Manajemen Absensi
            </h2>
            <p class="ins-header-subtitle">Kelola absensi mahasiswa untuk setiap kelas praktikum yang Anda ampu.</p>
        </div>
        <div class="ins-header-icon">
            <i class="fas fa-calendar-check glow-icon"></i>
        </div>
    </div>

    {{-- Bagian Filter --}}
    <div class="ins-filter-section">
        <form action="{{ route('instruktur.absensi.index') }}" method="GET" class="ins-filter-form">
            <div class="ins-filter-grid">
                <div class="ins-filter-group">
                    <label for="kelas_id">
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
                    <label for="praktikum_id">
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
                <a href="{{ route('instruktur.absensi.index') }}" class="ins-btn-reset">
                    <i class="fas fa-times"></i> Reset Filter
                </a>
            </div>
            @endif
        </form>
    </div>

    {{-- Daftar Kartu Jadwal --}}
    <div class="ins-classes-section" style="margin-top: 2rem;">
        <div class="ins-section-title">
            <h3><i class="fas fa-list-ul"></i> Daftar Jadwal Praktikum</h3>
            <span class="ins-class-count">{{ $jadwal->count() }} Jadwal</span>
        </div>

        @if($jadwal->count() > 0)
        <div class="ins-classes-list">
            @foreach($jadwal as $j)
            <div class="ins-class-row">
                <div class="ins-row-left">
                    <div class="ins-row-icon" style="background: {{ ['#ecfeff','#e0f2fe','#ecfdf5','#ede9fe','#fffbeb'][$loop->index % 5] }}; color: {{ ['#0e7490','#0f4c75','#059669','#7c3aed','#d97706'][$loop->index % 5] }};">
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
                        <span class="ins-meta-time"><i class="fas fa-clock"></i> {{ $j->hari ?? '-' }}, {{ \Carbon\Carbon::parse($j->jam_mulai)->format('H:i') ?? '-' }} - {{ \Carbon\Carbon::parse($j->jam_selesai)->format('H:i') ?? '-' }}</span>
                        <span class="ins-meta-room"><i class="fas fa-door-open"></i> {{ $j->ruangan->nama_ruangan ?? '-' }}</span>
                        <span class="ins-meta-session"><i class="fas fa-calendar-check"></i> {{ $j->sesi->count() ?? 0 }} Sesi</span>
                    </div>
                </div>

                <div class="ins-row-right">
                    <a href="{{ route('instruktur.absensi.sesi', $j) }}" class="ins-btn-action">
                        <i class="fas fa-clipboard-list"></i> Kelola Absensi
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div class="ins-empty-state">
            <div class="ins-empty-icon">
                <i class="fas fa-calendar-times"></i>
            </div>
            <h4>Belum Ada Jadwal</h4>
            <p>Anda belum memiliki jadwal praktikum yang aktif berdasarkan filter saat ini.</p>
        </div>
        @endif
    </div>
</div>
@endsection

@push('styles')
<style>
    /* ===================================================
       INSTRUKTUR ABSENSI — NAVY-TEAL THEME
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
    }

    .ins-header-content {
        position: relative;
        z-index: 2;
    }

    .ins-header-title {
        font-size: 1.8rem;
        font-weight: 800;
        color: #ffffff;
        margin: 0 0 0.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .ins-header-title i {
        background: rgba(255, 255, 255, 0.2);
        padding: 0.5rem;
        border-radius: 12px;
        font-size: 1.4rem;
        backdrop-filter: blur(4px);
    }

    .ins-header-subtitle {
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.95rem;
        margin: 0;
        font-weight: 500;
    }

    .ins-header-icon {
        position: relative;
        z-index: 2;
    }

    .ins-header-icon i {
        font-size: 4.5rem;
        color: rgba(255, 255, 255, 0.15);
        transform: rotate(15deg);
    }

    /* -------- BAGIAN FILTER -------- */
    .ins-filter-section {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid #f1f5f9;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        margin-bottom: 2rem;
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

    .ins-filter-group label {
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-size: 0.85rem;
        font-weight: 700;
        color: #475569;
        margin-bottom: 0.6rem;
    }

    .ins-filter-group label i {
        color: #10b981;
    }

    .ins-select-wrapper {
        position: relative;
    }

    .ins-select {
        width: 100%;
        padding: 0.75rem 1rem;
        padding-right: 2.5rem;
        border: 1px solid #e2e8f0;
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
    }

    .ins-btn-reset:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    /* -------- KARTU JADWAL -------- */
    .ins-section-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.25rem;
    }

    .ins-section-title h3 {
        font-size: 1.1rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .ins-section-title h3 i {
        color: #10b981;
        font-size: 1rem;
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
        gap: 0.85rem;
    }

    .ins-class-row {
        background: white;
        border: 1px solid #f1f5f9;
        border-radius: 16px;
        padding: 1.25rem 1.5rem;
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
        gap: 1.25rem;
        flex: 1.2;
        min-width: 0;
    }

    .ins-row-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        flex-shrink: 0;
    }

    .ins-row-info {
        min-width: 0;
    }

    .ins-row-info h4 {
        font-size: 1.1rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0 0 0.3rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .ins-row-info p {
        font-size: 0.85rem;
        color: #64748b;
        margin: 0;
        font-weight: 500;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 0.5rem;
    }

    .text-teal {
        color: #0d9488;
        font-weight: 600;
    }

    .ins-row-kelas-badge {
        display: inline-block;
        background: #f1f5f9;
        color: #475569;
        padding: 0.15rem 0.6rem;
        border-radius: 6px;
        font-weight: 700;
        font-size: 0.75rem;
        border: 1px solid #e2e8f0;
    }

    .ins-row-center {
        flex: 1.5;
    }

    .ins-row-meta {
        display: flex;
        gap: 1.5rem;
        align-items: center;
        flex-wrap: wrap;
    }

    .ins-row-meta span {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
        color: #475569;
        font-weight: 500;
        white-space: nowrap;
    }

    .ins-row-meta span i {
        color: #cbd5e1;
        font-size: 0.95rem;
    }

    .ins-meta-time { background: #f8fafc; padding: 0.45rem 0.85rem; border-radius: 8px; border: 1px solid #f1f5f9; }
    .ins-meta-time i { color: #10b981 !important; }

    .ins-row-right {
        flex-shrink: 0;
    }

    .ins-btn-action {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 0.7rem 1.25rem;
        border-radius: 10px;
        font-size: 0.9rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.2);
    }

    .ins-btn-action:hover {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.3);
        transform: translateY(-2px);
    }

    /* -------- KEADAAN KOSONG (EMPTY STATE) -------- */
    .ins-empty-state {
        text-align: center;
        padding: 4rem 2rem;
        background: white;
        border-radius: 16px;
        border: 2px dashed #e2e8f0;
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
        margin: 0;
    }

    /* -------- DESAIN RESPONSIF -------- */
    @media (max-width: 991px) {
        .ins-class-row {
            flex-direction: column;
            align-items: flex-start;
            gap: 1.25rem;
        }

        .ins-row-center {
            width: 100%;
        }

        .ins-row-right {
            width: 100%;
        }

        .ins-btn-action {
            width: 100%;
            justify-content: center;
        }
    }

    @media (max-width: 768px) {
        .ins-page-header {
            padding: 1.25rem 1.25rem;
            flex-direction: row;
            align-items: center;
            gap: 0.75rem;
            border-radius: 16px;
        }

        .ins-header-title {
            font-size: 1.25rem;
            gap: 0.5rem;
        }

        .ins-header-title i {
            font-size: 1.1rem;
            padding: 0.4rem;
            border-radius: 10px;
        }

        .ins-header-subtitle {
            font-size: 0.8rem;
        }

        .ins-header-icon {
            display: none;
        }

        .ins-filter-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush


