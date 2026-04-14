@extends('layouts.instruktur')

@section('title', 'Tambah Sesi')

@section('content')
<div class="ins-dashboard">
    {{-- Bagian Header Halaman --}}
    <div class="ins-page-header">
        <i class="fas fa-calendar-plus ins-header-watermark"></i>
        <div class="ins-header-content">
            <h2 class="ins-header-title">
                <i class="fas fa-calendar-plus"></i>
                Tambah Sesi Pertemuan
            </h2>
            <p class="ins-header-subtitle" style="margin-bottom: 0.5rem;">{{ $jadwal->praktikum->nama_praktikum ?? '-' }}</p>
            <p class="ins-header-subtitle">
                <span class="ins-badge-kelas" style="margin-right: 0.5rem;">Kelas {{ $jadwal->kelas->nama_kelas ?? '-' }}</span> 
                <i class="fas fa-clock" style="margin: 0 0.4rem 0 0; background:none; padding:0; font-size: 0.9em; backdrop-filter:none;"></i> {{ $jadwal->hari }}, {{ \Carbon\Carbon::parse($jadwal->jam_mulai)->format('H:i') }} - {{ \Carbon\Carbon::parse($jadwal->jam_selesai)->format('H:i') }}
            </p>
        </div>
    </div>

    {{-- Form Tambah Sesi --}}
    <div class="ins-form-container">
        <form action="{{ route('instruktur.absensi.store-sesi', $jadwal) }}" method="POST" class="ins-form-card">
            @csrf
            
            <div class="ins-section-title" style="margin-bottom: 1.5rem;">
                <h3><i class="fas fa-edit"></i> Detail Sesi Baru</h3>
            </div>

            <div class="ins-form-group">
                <label for="pertemuan_ke">Pertemuan Ke <span class="ins-required">*</span></label>
                <div class="ins-input-wrapper">
                    <div class="ins-input-icon"><i class="fas fa-hashtag"></i></div>
                    <input type="number" name="pertemuan_ke" id="pertemuan_ke" 
                           value="{{ old('pertemuan_ke', $nextPertemuan) }}" 
                           min="1" required class="ins-form-control">
                </div>
                @error('pertemuan_ke')
                    <span class="ins-error-text"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                @enderror
            </div>

            <div class="ins-form-group">
                <label for="tanggal">Tanggal Pertemuan <span class="ins-required">*</span></label>
                <div class="ins-input-wrapper">
                    <div class="ins-input-icon"><i class="fas fa-calendar-alt"></i></div>
                    <input type="date" name="tanggal" id="tanggal" 
                           value="{{ old('tanggal', date('Y-m-d')) }}" 
                           required class="ins-form-control">
                </div>
                @error('tanggal')
                    <span class="ins-error-text"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                @enderror
            </div>

            <div class="ins-form-group">
                <label for="materi">Materi (Opsional)</label>
                <div class="ins-input-wrapper">
                    <div class="ins-input-icon"><i class="fas fa-book"></i></div>
                    <input type="text" name="materi" id="materi" 
                           value="{{ old('materi') }}" 
                           placeholder="Contoh: Pengenalan Dasar Laboratorium" 
                           class="ins-form-control">
                </div>
                @error('materi')
                    <span class="ins-error-text"><i class="fas fa-exclamation-circle"></i> {{ $message }}</span>
                @enderror
            </div>

            <div class="ins-form-actions">
                <a href="{{ route('instruktur.absensi.sesi', $jadwal) }}" class="ins-btn-back">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="ins-btn-action">
                    <i class="fas fa-save"></i> Simpan Sesi
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
    /* ===================================================
       FORM TAMBAH SESI — TEMA EMERALD GREEN NAVY-TEAL
       =================================================== */

    .ins-dashboard {
        color: #1e293b;
        max-width: 900px; /* Lebar dibatasi untuk form */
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
        bottom: -40%;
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

    /* -------- FORM STYLES -------- */
    .ins-form-container {
        width: 100%;
    }

    .ins-form-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05);
        border: 1px solid #f1f5f9;
    }

    .ins-section-title h3 {
        font-size: 1.1rem;
        font-weight: 800;
        color: #0f172a;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        border-bottom: 2px solid #f1f5f9;
        padding-bottom: 0.75rem;
    }

    .ins-section-title h3 i {
        color: #10b981;
        font-size: 1rem;
    }

    .ins-form-group {
        margin-bottom: 1.5rem;
    }

    .ins-form-group label {
        display: block;
        font-size: 0.9rem;
        font-weight: 600;
        color: #334155;
        margin-bottom: 0.5rem;
    }

    .ins-required {
        color: #ef4444;
    }

    .ins-input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .ins-input-icon {
        position: absolute;
        left: 1rem;
        color: #94a3b8;
        font-size: 1rem;
        pointer-events: none;
    }

    .ins-form-control {
        width: 100%;
        padding: 0.8rem 1rem 0.8rem 2.8rem;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        font-size: 0.95rem;
        color: #0f172a;
        background: #f8fafc;
        transition: all 0.25s ease;
        font-family: inherit; /* Inherit global font (Poppins/Jakarta) */
    }

    .ins-form-control:focus {
        outline: none;
        border-color: #10b981;
        background: #ffffff;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.1);
    }
    
    .ins-form-control::placeholder {
        color: #94a3b8;
    }

    .ins-error-text {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.85rem;
        font-weight: 500;
        color: #ef4444;
        margin-top: 0.5rem;
    }

    /* -------- TOMBOL ------- */
    .ins-form-actions {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 1rem;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 1px solid #f1f5f9;
    }

    .ins-btn-action {
        display: inline-flex;
        align-items: center;
        gap: 0.6rem;
        background: linear-gradient(135deg, #10b981 0%, #059669 100%);
        color: white;
        padding: 0.8rem 1.5rem;
        border-radius: 10px;
        font-size: 0.95rem;
        font-weight: 700;
        text-decoration: none;
        transition: all 0.25s;
        box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
        border: none;
        cursor: pointer;
    }

    .ins-btn-action:hover {
        background: linear-gradient(135deg, #059669 0%, #10b981 100%);
        box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35);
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

    /* -------- RESPONSIVE -------- */
    @media (max-width: 768px) {
        .ins-page-header {
            padding: 1.25rem 1.25rem;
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
            padding: 0.2rem 0.55rem;
        }

        .ins-header-watermark {
            font-size: 8rem;
        }

        .ins-form-card {
            padding: 1.25rem;
        }

        .ins-form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .ins-btn-action, .ins-btn-back {
            justify-content: center;
            width: 100%;
        }
    }
</style>
@endpush

