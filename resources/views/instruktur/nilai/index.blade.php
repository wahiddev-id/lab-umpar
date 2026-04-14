@extends('layouts.instruktur')

@section('title', 'Penilaian')

@section('content')
<div class="ins-dashboard">

    {{-- Header Halaman --}}
    <div class="ins-page-header">
        <i class="fas fa-star ins-header-watermark"></i>
        <div class="ins-header-content">
            <h2 class="ins-header-title">
                <i class="fas fa-star"></i>
                Manajemen Nilai
            </h2>
            <p class="ins-header-subtitle">Kelola dan input nilai mahasiswa untuk setiap kelas praktikum secara online.</p>
        </div>
    </div>

    {{-- Bagian Filter --}}
    <div class="ins-filter-section">
        <form action="{{ route('instruktur.nilai.index') }}" method="GET" class="filter-form">
            <div class="ins-filter-grid">
                <div class="ins-filter-group">
                    <label for="kelas_id" class="ins-filter-label">
                        <i class="fas fa-filter"></i> Filter Kelas
                    </label>
                    <select name="kelas_id" id="kelas_id" class="ins-filter-select" onchange="this.form.submit()">
                        <option value="">Semua Kelas</option>
                        @foreach($kelasList as $k)
                            <option value="{{ $k->id }}" {{ request('kelas_id') == $k->id ? 'selected' : '' }}>
                                {{ $k->nama_kelas }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="ins-filter-group">
                    <label for="praktikum_id" class="ins-filter-label">
                        <i class="fas fa-flask"></i> Filter Praktikum
                    </label>
                    <select name="praktikum_id" id="praktikum_id" class="ins-filter-select" onchange="this.form.submit()">
                        <option value="">Semua Praktikum</option>
                        @foreach($praktikumList as $p)
                            <option value="{{ $p->id }}" {{ request('praktikum_id') == $p->id ? 'selected' : '' }}>
                                Praktikum {{ $p->praktikum_ke }} - {{ $p->nama_praktikum }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            @if(request('kelas_id') || request('praktikum_id'))
            <div class="ins-filter-action">
                <a href="{{ route('instruktur.nilai.index') }}" class="ins-btn-reset">
                    <i class="fas fa-times"></i> Reset Filter
                </a>
            </div>
            @endif
        </form>
    </div>

    {{-- Daftar Kelas / Jadwal --}}
    <div class="ins-classes-section" style="margin-top: 2rem;">
        <div class="ins-section-title">
            <h3><i class="fas fa-clipboard-list"></i> Daftar Kelas Praktikum</h3>
            <span class="ins-class-count">{{ $jadwal->count() }} Kelas</span>
        </div>

        <div class="ins-classes-list">
            @if($jadwal->count() > 0)
                @foreach($jadwal as $j)
                <div class="ins-class-row">
                    <div class="ins-row-left">
                        <div class="ins-row-icon" style="background: {{ ['#ecfeff','#e0f2fe','#ecfdf5','#ede9fe','#fffbeb'][$loop->index % 5] }}; color: {{ ['#0e7490','#0f4c75','#059669','#7c3aed','#d97706'][$loop->index % 5] }};">
                            <i class="fas fa-award"></i>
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
                        </div>
                    </div>

                    @php
                        // Menghitung progress nilai
                        $totalPeserta = \App\Models\PendaftaranPraktikum::where('kelas_id', $j->kelas_id)
                                                                        ->where('praktikum_id', $j->praktikum_id)
                                                                        ->where('status', 'diterima')
                                                                        ->count();
                        $sudahDinilai = \App\Models\Nilai::whereNotNull('nilai_akhir')
                                                          ->whereHas('pendaftaran', function($q) use ($j) {
                                                              $q->where('kelas_id', $j->kelas_id)
                                                                ->where('praktikum_id', $j->praktikum_id);
                                                          })->count();
                        
                        $isLengkap = ($totalPeserta > 0 && $sudahDinilai >= $totalPeserta);
                    @endphp

                    <div class="ins-row-right">
                        <div class="ins-progress-badge">
                            @if($j->is_nilai_final)
                                <span style="font-size: 0.85rem; font-weight: 800; color: #059669; background: #ecfdf5; padding: 0.3rem 0.8rem; border-radius: 8px; border: 1px solid #a7f3d0;">
                                    <i class="fas fa-check-circle"></i> Nilai Final
                                </span>
                            @else
                                <span style="font-size: 0.75rem; font-weight: 700; color: {{ $isLengkap ? '#059669' : '#ef4444' }};">
                                    <i class="fas {{ $isLengkap ? 'fa-check-circle' : 'fa-spinner fa-spin' }}"></i> {{ $sudahDinilai }}/{{ $totalPeserta }}
                                </span>
                                <span style="font-size: 0.65rem; color: #64748b; text-transform: uppercase; font-weight: 800; letter-spacing: 0.5px;">Mahasiswa Dinilai</span>
                            @endif
                        </div>
                        <div class="ins-action-buttons">
                            <a href="{{ route('instruktur.nilai.show', $j) }}" class="ins-btn-outline-indigo" title="Lihat Rekap Nilai">
                                <i class="fas fa-eye"></i> Lihat Nilai
                            </a>
                            @if(!$j->is_nilai_final)
                                <a href="{{ route('instruktur.nilai.edit', $j) }}" class="ins-btn-action-green" title="Input/Edit Nilai">
                                    <i class="fas fa-edit"></i> Input Nilai
                                </a>
                            @else
                                <span class="ins-btn-action-disabled" title="Nilai Terkunci" style="display: inline-flex; align-items: center; gap: 0.5rem; background: #f1f5f9; color: #94a3b8; padding: 0.65rem 1.1rem; border-radius: 10px; font-size: 0.85rem; font-weight: 700; cursor: not-allowed; border: 1px solid #e2e8f0;">
                                    <i class="fas fa-lock"></i> Terkunci
                                </span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            @else
                <div class="ins-empty-state">
                    <div class="ins-empty-icon">
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <h4>Belum Ada Kelas/Jadwal</h4>
                    <p>Anda belum memiliki jadwal praktikum yang aktif untuk dinilai, atau tidak ada yang cocok dengan filter yang Anda pasang.</p>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection

@push('styles')
<style>
    /* ===================================================
       INSTRUKTUR NILAI INDEX — EMERALD GREEN NAVY-TEAL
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
        margin-bottom: 2rem;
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

    /* -------- BAGIAN FILTER -------- */
    .ins-filter-section {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        border: 1px solid #f1f5f9;
    }

    .ins-filter-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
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
        color: #059669; /* Aksen Emerald */
    }

    .ins-filter-select {
        width: 100%;
        padding: 0.75rem 1rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 0.9rem;
        color: #1e293b;
        background-color: #f8fafc;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        font-family: inherit;
        font-weight: 500;
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='none' stroke='%2364748b' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'%3E%3C/polyline%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 1rem center;
        background-size: 1em;
    }

    .ins-filter-select:focus,
    .ins-filter-select:hover {
        border-color: #10b981;
        background-color: #ffffff;
        outline: none;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    .ins-filter-action {
        margin-top: 1.25rem;
        display: flex;
        justify-content: flex-end;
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
        font-weight: 700;
        text-decoration: none;
        transition: all 0.2s;
        border: 1px solid #e2e8f0;
    }

    .ins-btn-reset:hover {
        background: #e2e8f0;
        color: #0f172a;
        border-color: #cbd5e1;
    }

    /* -------- DAFTAR KELAS (BARIS CARDS) -------- */
    .ins-classes-section {
        background: white;
        border-radius: 16px;
        box-shadow: 0 4px 20px rgba(15, 23, 42, 0.04);
        border: 1px solid #f1f5f9;
        overflow: hidden; /* Untuk efek latar belakang header jika diperlukan */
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
        background: #e2e8f0;
        color: #475569;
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
        transition: all 0.25s;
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
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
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
        background: #f59e0b;
        color: #ffffff;
        padding: 0.15rem 0.45rem;
        border-radius: 5px;
        font-weight: 800;
        font-size: 0.7rem;
        border: none;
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

    .ins-meta-time, .ins-meta-room {
        font-size: 0.8rem;
        color: #475569;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-weight: 500;
    }

    .ins-meta-time i, .ins-meta-room i {
        color: #94a3b8;
        width: 14px;
        text-align: center;
    }

    .ins-row-right {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-shrink: 0;
        gap: 1rem;
    }

    .ins-progress-badge {
        display: flex;
        flex-direction: column;
        align-items: flex-end;
    }

    .ins-action-buttons {
        display: flex;
        gap: 0.75rem;
    }

    /* Tombol Aksi */
    .ins-btn-action-green {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 0.65rem 1.1rem;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.25);
        border: none;
        white-space: nowrap;
    }

    .ins-btn-action-green:hover {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        transform: translateY(-2px);
    }

    .ins-btn-outline-indigo {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: white;
        color: #4f46e5;
        padding: 0.65rem 1.1rem;
        border-radius: 10px;
        font-size: 0.85rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s;
        border: 2px solid #e0e7ff;
        white-space: nowrap;
    }

    .ins-btn-outline-indigo:hover {
        background: #eef2ff;
        border-color: #c7d2fe;
        color: #4338ca;
    }

    /* ------- KEADAAN KOSONG -------- */
    .ins-empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .ins-empty-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: #f1f5f9;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 1.5rem;
        font-size: 2.5rem;
        color: #94a3b8;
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
            padding-left: 4.25rem; /* Sejajar dengan teks info */
            margin-top: -0.5rem;
            margin-bottom: 0.5rem;
        }

        .ins-row-meta {
            flex-direction: row;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .ins-row-right {
            justify-content: flex-start;
            padding-left: 4.25rem;
        }
    }

    @media (max-width: 640px) {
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

        .ins-section-title {
            flex-direction: column;
            justify-content: center;
            gap: 0.6rem;
            text-align: center;
        }

        .ins-section-title h3 {
            justify-content: center;
        }

        .ins-filter-grid {
            grid-template-columns: 1fr;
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
            flex-direction: column;
            width: 100%;
            align-items: center;
        }

        .ins-progress-badge {
            align-items: center;
            margin-bottom: 0.5rem;
        }

        .ins-action-buttons {
            flex-direction: column;
            width: 100%;
        }

        .ins-btn-action-green, .ins-btn-outline-indigo {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

