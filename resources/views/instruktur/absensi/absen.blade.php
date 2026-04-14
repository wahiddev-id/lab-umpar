@extends('layouts.instruktur')

@section('title', 'Input Absensi')

@section('content')
<div class="ins-dashboard">
    {{-- Bagian Header Halaman --}}
    <div class="ins-page-header">
        <i class="fas fa-clipboard-check ins-header-watermark"></i>
        <div class="ins-header-content">
            <h2 class="ins-header-title">
                <i class="fas fa-clipboard-check"></i>
                Absensi Pertemuan {{ $sesi->pertemuan_ke }}
            </h2>
            <p class="ins-header-subtitle" style="margin-bottom: 0.5rem;">{{ $sesi->jadwal->praktikum->nama_praktikum ?? '-' }}</p>
            <p class="ins-header-subtitle">
                <span class="ins-badge-kelas" style="margin-right: 0.5rem;">Kelas {{ $sesi->jadwal->kelas->nama_kelas ?? '-' }}</span> 
                <i class="fas fa-calendar-alt" style="margin: 0 0.4rem 0 0; background:none; padding:0; font-size: 0.9em; backdrop-filter:none;"></i> {{ \Carbon\Carbon::parse($sesi->tanggal)->format('d F Y') }}
            </p>
            @if($sesi->materi)
            <div style="margin-top: 1rem;">
                <span class="ins-materi-badge"><i class="fas fa-book"></i> {{ $sesi->materi }}</span>
            </div>
            @endif
        </div>
    </div>

    {{-- Form Input Absensi --}}
    <form action="{{ route('instruktur.absensi.store-absen', $sesi) }}" method="POST">
        @csrf
        
        <div class="ins-classes-section">
            <div class="ins-section-title">
                <h3><i class="fas fa-users"></i> Daftar Peserta</h3>
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <span class="ins-class-count">{{ $pendaftaran->count() }} Mahasiswa</span>
                    @if(!$is_locked)
                    <button type="button" class="ins-btn-outline-green btn-sm" onclick="setAllStatus('Hadir')">
                        <i class="fas fa-check-double"></i> Panggil Semua Hadir
                    </button>
                    @endif
                </div>
            </div>

            <div class="ins-card-body">
                @if($pendaftaran->count() > 0)
                <div class="ins-absensi-list">
                    @foreach($pendaftaran as $index => $p)
                    <div class="ins-absensi-item">
                        <div class="ins-item-left">
                            <div class="ins-peserta-number">{{ $index + 1 }}</div>
                            <div class="ins-peserta-info">
                                @if(isset($p->peserta->user->avatar) && $p->peserta->user->avatar)
                                    <img src="{{ Storage::url($p->peserta->user->avatar) }}" alt="{{ $p->peserta->nama }}" class="ins-peserta-avatar" style="object-fit: cover;">
                                @else
                                    <div class="ins-peserta-avatar">
                                        {{ strtoupper(substr($p->peserta->nama ?? 'P', 0, 1)) }}
                                    </div>
                                @endif
                                <div class="ins-peserta-details">
                                    <h4>{{ $p->peserta->nama ?? '-' }}</h4>
                                    <span>{{ $p->peserta->nim ?? '-' }}</span>
                                </div>
                            </div>
                        </div>

                        <div class="ins-item-right">
                            <input type="hidden" name="absensi[{{ $index }}][pendaftaran_id]" value="{{ $p->id }}">
                            
                            <div class="ins-status-options {{ $is_locked ? 'locked' : '' }}">
                                <label class="ins-status-option hadir">
                                    <input type="radio" name="absensi[{{ $index }}][status]" value="Hadir" 
                                           {{ isset($absensi[$p->id]) && $absensi[$p->id] == 'Hadir' ? 'checked' : '' }} 
                                           {{ $is_locked ? 'disabled' : 'required' }}>
                                    <span><i class="fas fa-check"></i> Hadir</span>
                                </label>
                                <label class="ins-status-option izin">
                                    <input type="radio" name="absensi[{{ $index }}][status]" value="Izin"
                                           {{ isset($absensi[$p->id]) && $absensi[$p->id] == 'Izin' ? 'checked' : '' }}
                                           {{ $is_locked ? 'disabled' : '' }}>
                                    <span><i class="fas fa-file-alt"></i> Izin</span>
                                </label>
                                <label class="ins-status-option sakit">
                                    <input type="radio" name="absensi[{{ $index }}][status]" value="Sakit"
                                           {{ isset($absensi[$p->id]) && $absensi[$p->id] == 'Sakit' ? 'checked' : '' }}
                                           {{ $is_locked ? 'disabled' : '' }}>
                                    <span><i class="fas fa-medkit"></i> Sakit</span>
                                </label>
                                <label class="ins-status-option alfa">
                                    <input type="radio" name="absensi[{{ $index }}][status]" value="Alfa"
                                           {{ isset($absensi[$p->id]) && $absensi[$p->id] == 'Alfa' ? 'checked' : '' }}
                                           {{ $is_locked ? 'disabled' : '' }}>
                                    <span><i class="fas fa-times"></i> Alfa</span>
                                </label>
                            </div>
                            
                            <div class="ins-keterangan-wrapper">
                                <i class="fas fa-comment-dots"></i>
                                <input type="text" name="absensi[{{ $index }}][keterangan]" 
                                       placeholder="Keterangan..." class="ins-keterangan-input"
                                       {{ $is_locked ? 'disabled' : '' }}>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
                @else
                <div class="ins-empty-state">
                    <div class="ins-empty-icon">
                        <i class="fas fa-users-slash"></i>
                    </div>
                    <h4>Kelas Kosong</h4>
                    <p>Belum ada mahasiswa yang terdaftar atau diterima di kelas ini.</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Action Bar Bawah --}}
        <div class="ins-action-bar">
            <a href="{{ route('instruktur.absensi.sesi', $sesi->jadwal) }}" class="ins-btn-back">
                <i class="fas fa-arrow-left"></i> Kembali ke Sesi
            </a>

            @if($pendaftaran->count() > 0)
                @if($is_locked)
                <div class="ins-locked-message">
                    <i class="fas fa-lock"></i> Absensi sesi ini telah disimpan dan permanen.
                </div>
                @else
                <button type="submit" class="ins-btn-action">
                    <i class="fas fa-save"></i> Simpan Data Absensi
                </button>
                @endif
            @endif
        </div>
    </form>
</div>

<script>
function setAllStatus(status) {
    document.querySelectorAll(`input[value="${status}"]`).forEach(radio => {
        radio.checked = true;
    });
}
</script>
@endsection

@push('styles')
<style>
    /* ===================================================
       HALAMAN INPUT ABSENSI — TEMA EMERALD GREEN NAVY-TEAL
       =================================================== */

    .ins-dashboard {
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
        bottom: -30%;
        font-size: 14rem;
        color: rgba(255, 255, 255, 0.08);
        transform: rotate(-10deg);
        z-index: 1;
        pointer-events: none;
    }

    .ins-header-content {
        position: relative;
        z-index: 2;
    }

    .ins-header-title {
        font-size: 1.5rem;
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
        font-size: 1.25rem;
        backdrop-filter: blur(4px);
    }

    .ins-header-subtitle {
        color: rgba(255, 255, 255, 0.9);
        font-size: 0.95rem;
        margin: 0;
        font-weight: 500;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
    }

    .ins-badge-kelas {
        background: #f59e0b;
        color: white;
        padding: 0.25rem 0.75rem;
        border-radius: 8px;
        font-weight: 800;
        font-size: 0.85rem;
        box-shadow: 0 2px 8px rgba(245, 158, 11, 0.4);
        border: 1px solid #d97706;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .ins-materi-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.35rem 0.85rem;
        background: rgba(255, 255, 255, 0.2);
        box-shadow: inset 0 0 0 1px rgba(255, 255, 255, 0.3);
        border-radius: 9999px;
        font-size: 0.8rem;
        font-weight: 600;
        color: white;
        backdrop-filter: blur(4px);
    }

    /* -------- KARTU DAFTAR PESERTA -------- */
    .ins-classes-section {
        background: white;
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
        border: 1px solid #f1f5f9;
        overflow: hidden;
    }

    .ins-section-title {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1.25rem 1.5rem;
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border-bottom: 1px solid #e2e8f0;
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
        color: #10b981;
        font-size: 1.1rem;
    }

    .ins-class-count {
        font-size: 0.8rem;
        font-weight: 700;
        background: #e2e8f0;
        color: #475569;
        padding: 0.3rem 0.8rem;
        border-radius: 8px;
    }

    .ins-card-body {
        padding: 1.5rem;
    }

    .ins-absensi-list {
        display: flex;
        flex-direction: column;
        gap: 1.2rem;
    }

    .ins-absensi-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1.5rem;
        padding: 1.25rem;
        background: #ffffff;
        border-radius: 16px;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.02);
        transition: all 0.3s ease;
    }

    .ins-absensi-item:hover {
        border-color: #cbd5e1;
        box-shadow: 0 6px 15px rgba(15, 23, 42, 0.06);
    }

    .ins-item-left {
        display: flex;
        align-items: center;
        gap: 1.25rem;
    }

    .ins-peserta-number {
        width: 38px;
        height: 38px;
        background: #f1f5f9;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        font-weight: 700;
        color: #475569;
        flex-shrink: 0;
    }

    .ins-peserta-info {
        display: flex;
        align-items: center;
        gap: 1rem;
        min-width: 200px;
    }

    .ins-peserta-avatar {
        width: 46px;
        height: 46px;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 800;
        font-size: 1rem;
        flex-shrink: 0;
        box-shadow: 0 4px 10px rgba(16, 185, 129, 0.2);
    }

    .ins-peserta-details h4 {
        font-size: 1rem;
        font-weight: 700;
        color: #0f172a;
        margin: 0 0 0.1rem;
    }

    .ins-peserta-details span {
        font-size: 0.8rem;
        font-weight: 500;
        color: #64748b;
    }

    .ins-item-right {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 1.25rem;
    }

    /* ------- PILIHAN STATUS ------- */
    .ins-status-options {
        display: flex;
        gap: 0.6rem;
    }

    .ins-status-option {
        cursor: pointer;
    }

    .ins-status-option input {
        display: none;
    }

    .ins-status-option span {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.6rem 0.85rem;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 700;
        border: 2px solid #e2e8f0;
        color: #64748b;
        background: white;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .ins-status-option:hover span {
        background: #f8fafc;
        border-color: #cbd5e1;
    }

    /* Hadir */
    .ins-status-option.hadir input:checked + span {
        background: #10b981;
        color: white;
        border-color: #10b981;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
    }

    /* Izin */
    .ins-status-option.izin input:checked + span {
        background: #f59e0b;
        color: white;
        border-color: #f59e0b;
        box-shadow: 0 4px 12px rgba(245, 158, 11, 0.3);
    }

    /* Sakit */
    .ins-status-option.sakit input:checked + span {
        background: #0ea5e9;
        color: white;
        border-color: #0ea5e9;
        box-shadow: 0 4px 12px rgba(14, 165, 233, 0.3);
    }

    /* Alfa */
    .ins-status-option.alfa input:checked + span {
        background: #ef4444;
        color: white;
        border-color: #ef4444;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.3);
    }

    /* Opsi Status Terkunci (Locked) */
    .ins-status-options.locked .ins-status-option {
        cursor: not-allowed;
        opacity: 0.7;
    }

    /* Keterangan */
    .ins-keterangan-wrapper {
        position: relative;
        flex: 1;
        max-width: 250px;
    }

    .ins-keterangan-wrapper i {
        position: absolute;
        left: 0.8rem;
        top: 50%;
        transform: translateY(-50%);
        color: #94a3b8;
        pointer-events: none;
    }

    .ins-keterangan-input {
        width: 100%;
        padding: 0.6rem 1rem 0.6rem 2.2rem;
        border: 2px solid #cbd5e1;
        border-radius: 10px;
        font-size: 0.85rem;
        background: #f1f5f9;
        transition: all 0.2s;
        font-family: inherit;
    }

    .ins-keterangan-input:focus {
        outline: none;
        border-color: #10b981;
        background: white;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, 0.1);
    }

    .ins-keterangan-input:disabled {
        background: #e2e8f0;
        cursor: not-allowed;
        color: #64748b;
    }

    /* -------- TOMBOL -------- */
    .ins-action-bar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-top: 1.5rem;
        padding-top: 1rem;
    }

    .ins-locked-message {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        background: #fef2f2;
        color: #ef4444;
        border: 1px solid #fca5a5;
        padding: 0.8rem 1.5rem;
        border-radius: 10px;
        font-size: 0.95rem;
        font-weight: 600;
    }

    .ins-btn-action {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 0.8rem 1.75rem;
        border-radius: 10px;
        font-size: 0.95rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s;
        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);
        border: none;
        cursor: pointer;
    }

    .ins-btn-action:hover {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        box-shadow: 0 6px 20px rgba(16, 185, 129, 0.4);
        transform: translateY(-2px);
    }

    .ins-btn-back {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        background: #f1f5f9;
        color: #475569;
        padding: 0.8rem 1.5rem;
        border-radius: 10px;
        font-size: 0.95rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s;
    }

    .ins-btn-back:hover {
        background: #e2e8f0;
        color: #0f172a;
    }

    .ins-btn-outline-green {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: #ecfdf5;
        color: #059669;
        border: 2px solid #a7f3d0;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 700;
        transition: all 0.2s;
        cursor: pointer;
    }

    .ins-btn-outline-green:hover {
        background: #d1fae5;
        border-color: #6ee7b7;
        color: #047857;
    }

    /* ------- KEADAAN KOSONG -------- */
    .ins-empty-state {
        text-align: center;
        padding: 4rem 2rem;
        border: 2px dashed #e2e8f0;
        border-radius: 12px;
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
        margin: 0;
    }

    /* -------- DESAIN RESPONSIF -------- */
    @media (max-width: 1024px) {
        .ins-absensi-item {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .ins-item-right {
            width: 100%;
            flex-direction: column;
            align-items: stretch;
            gap: 1rem;
            padding-top: 1rem;
            border-top: 1px dashed #e2e8f0;
        }

        .ins-status-options {
            justify-content: space-between;
            width: 100%;
        }

        .ins-status-option {
            flex: 1;
            text-align: center;
        }

        .ins-status-option span {
            width: 100%;
            justify-content: center;
        }

        .ins-keterangan-wrapper {
            max-width: 100%;
        }
    }

    @media (max-width: 640px) {
        .ins-page-header {
            padding: 1.25rem;
            border-radius: 16px;
        }

        .ins-header-title {
            font-size: 1.2rem;
            gap: 0.5rem;
        }

        .ins-header-title i {
            font-size: 1rem;
            padding: 0.4rem;
            border-radius: 10px;
        }

        .ins-header-subtitle {
            font-size: 0.8rem;
        }

        .ins-badge-kelas {
            font-size: 0.75rem;
            padding: 0.2rem 0.5rem;
        }

        .ins-header-watermark {
            font-size: 8rem;
        }

        .ins-section-title {
            flex-direction: column;
            align-items: flex-start;
            gap: 1rem;
        }

        .ins-status-options {
            flex-wrap: wrap;
        }

        .ins-status-option {
            flex: 1 1 45%;
        }

        .ins-action-bar {
            flex-direction: column-reverse;
            gap: 1rem;
        }

        .ins-action-bar .ins-btn-action,
        .ins-action-bar .ins-btn-back {
            width: 100%;
            justify-content: center;
        }
    }
</style>
@endpush

